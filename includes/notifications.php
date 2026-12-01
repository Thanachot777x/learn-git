<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * ดึงค่าตั้งค่าการแจ้งเตือน LINE / Email (คืนค่าเริ่มต้นถ้ายังไม่มีตาราง)
 */
function getNotificationSettings(PDO $pdo): array {
    $defaults = [
        'line_enabled'       => 0,
        'line_channel_token' => '',
        'line_target_id'     => '',
        'email_enabled'      => 0,
        'smtp_host'          => 'smtp.gmail.com',
        'smtp_port'          => 587,
        'smtp_secure'        => 'tls',
        'smtp_user'          => '',
        'smtp_pass'          => '',
        'smtp_from_name'     => 'ระบบแจ้งซ่อมไอที โรงเรียนบ้านครัวฯ',
    ];
    try {
        $row = $pdo->query("SELECT * FROM notification_settings WHERE id = 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        return $row ? array_merge($defaults, $row) : $defaults;
    } catch (PDOException $e) {
        return $defaults;
    }
}

/**
 * ส่งข้อความผ่าน LINE Messaging API (Push Message)
 */
function sendLinePushMessage(string $channelToken, string $toId, string $text, ?string &$errorMsg = null): bool {
    if ($channelToken === '' || $toId === '' || !function_exists('curl_init')) {
        $errorMsg = 'ยังไม่ได้ตั้งค่า Channel Access Token / Target ID หรือไม่รองรับ cURL';
        return false;
    }

    $payload = json_encode([
        'to' => $toId,
        'messages' => [
            ['type' => 'text', 'text' => $text]
        ]
    ], JSON_UNESCAPED_UNICODE);

    $ch = curl_init('https://api.line.me/v2/bot/message/push');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $channelToken,
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 4,
        CURLOPT_CONNECTTIMEOUT => 3,
    ]);
    $res      = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($res === false) {
        $errorMsg = 'เชื่อมต่อ LINE API ไม่สำเร็จ: ' . $curlErr;
        return false;
    }
    if ($httpCode >= 200 && $httpCode < 300) {
        return true;
    }

    $decoded  = json_decode($res, true);
    $errorMsg = 'LINE API Error (' . $httpCode . '): ' . ($decoded['message'] ?? $res);
    return false;
}

/**
 * อ่านผลตอบกลับจาก SMTP server รองรับหลายบรรทัด
 */
function smtpReadResponse($fp): array {
    $data = '';
    $code = 0;
    while (!feof($fp)) {
        $line = @fgets($fp, 515);
        if ($line === false) break;
        $data .= $line;
        $code  = (int) substr($line, 0, 3);
        if (strlen($line) >= 4 && $line[3] === ' ') break;
    }
    return [$code, trim($data)];
}

function smtpSendCommand($fp, string $cmd, array $expectedCodes, ?string &$errorMsg = null): bool {
    fwrite($fp, $cmd . "\r\n");
    [$code, $resp] = smtpReadResponse($fp);
    if (!in_array($code, $expectedCodes, true)) {
        $errorMsg = "SMTP Error [{$code}]: {$resp}";
        return false;
    }
    return true;
}

/**
 * ส่งอีเมลผ่าน SMTP (รองรับ Gmail TLS/SSL และ SMTP ทั่วไป)
 */
function sendSmtpEmail(array $cfg, string $toEmail, string $subject, string $bodyHtml, ?string &$errorMsg = null): bool {
    $host   = trim($cfg['smtp_host'] ?? '');
    $port   = (int) ($cfg['smtp_port'] ?? 587);
    $secure = $cfg['smtp_secure'] ?? 'tls';
    $user   = trim($cfg['smtp_user'] ?? '');
    $pass   = (string) ($cfg['smtp_pass'] ?? '');
    $fromName = trim($cfg['smtp_from_name'] ?? 'IT Support');

    if ($host === '' || $user === '' || $pass === '' || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'ข้อมูล SMTP หรืออีเมลปลายทางไม่ครบถ้วน';
        return false;
    }

    $remote = ($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $ctx    = stream_context_create([
        'ssl' => [
            'verify_peer'      => true,
            'verify_peer_name' => true,
        ]
    ]);
    $fp = @stream_socket_client($remote, $errno, $errstr, 5, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) {
        $errorMsg = "เชื่อมต่อ SMTP ไม่ได้ ({$errno}): {$errstr}";
        return false;
    }
    stream_set_timeout($fp, 5);

    [$code, $resp] = smtpReadResponse($fp);
    if ($code !== 220) {
        $errorMsg = "SMTP Greeting Error [{$code}]: {$resp}";
        fclose($fp);
        return false;
    }

    if (!smtpSendCommand($fp, 'EHLO localhost', [250], $errorMsg)) {
        fclose($fp);
        return false;
    }

    if ($secure === 'tls') {
        if (!smtpSendCommand($fp, 'STARTTLS', [220], $errorMsg)) {
            fclose($fp);
            return false;
        }
        if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
            $errorMsg = 'ไม่สามารถเข้ารหัส TLS กับเซิร์ฟเวอร์ SMTP ได้';
            fclose($fp);
            return false;
        }
        if (!smtpSendCommand($fp, 'EHLO localhost', [250], $errorMsg)) {
            fclose($fp);
            return false;
        }
    }

    if (!smtpSendCommand($fp, 'AUTH LOGIN', [334], $errorMsg) ||
        !smtpSendCommand($fp, base64_encode($user), [334], $errorMsg) ||
        !smtpSendCommand($fp, base64_encode($pass), [235], $errorMsg)) {
        fclose($fp);
        return false;
    }

    if (!smtpSendCommand($fp, "MAIL FROM:<{$user}>", [250], $errorMsg) ||
        !smtpSendCommand($fp, "RCPT TO:<{$toEmail}>", [250, 251], $errorMsg) ||
        !smtpSendCommand($fp, 'DATA', [354], $errorMsg)) {
        fclose($fp);
        return false;
    }

    $encFrom    = '=?UTF-8?B?' . base64_encode($fromName) . '?=';
    $encSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $headers = [
        "From: {$encFrom} <{$user}>",
        "To: <{$toEmail}>",
        "Subject: {$encSubject}",
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
    ];
    $messageData = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($bodyHtml));
    fwrite($fp, $messageData . "\r\n.\r\n");

    [$endCode, $endResp] = smtpReadResponse($fp);
    fwrite($fp, "QUIT\r\n");
    fclose($fp);

    if ($endCode !== 250) {
        $errorMsg = "SMTP Send Error [{$endCode}]: {$endResp}";
        return false;
    }
    return true;
}

/**
 * กระจายการแจ้งเตือนไปยัง LINE / Email ภายนอก (ไม่ขัดจังหวะการทำงานหลักหากส่งไม่สำเร็จ)
 */
function dispatchExternalNotification(PDO $pdo, array $targetUsers, string $title, string $message, ?string $link = null, bool $includeCentralLine = false): void {
    $cfg = getNotificationSettings($pdo);
    $lineOn  = !empty($cfg['line_enabled']) && !empty($cfg['line_channel_token']);
    $emailOn = !empty($cfg['email_enabled']) && !empty($cfg['smtp_user']) && !empty($cfg['smtp_pass']);
    if (!$lineOn && !$emailOn) {
        return;
    }

    $textBody = "🔔 {$title}\n{$message}";
    $htmlBody = '<div style="font-family:sans-serif;padding:16px;border:1px solid #e2e8f0;border-radius:10px;max-width:520px;">'
        . '<h3 style="margin:0 0 8px;color:#1d4ed8;">' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h3>'
        . '<p style="margin:0 0 12px;color:#334155;font-size:14px;">' . nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) . '</p>'
        . '<hr style="border:none;border-top:1px solid #f1f5f9;">'
        . '<small style="color:#64748b;">ระบบแจ้งซ่อมไอที โรงเรียนบ้านครัว(ซิเมนต์ไทยสงเคราะห์)</small>'
        . '</div>';

    if ($lineOn) {
        $lineIds = [];
        if ($includeCentralLine && !empty($cfg['line_target_id'])) {
            $lineIds[] = trim($cfg['line_target_id']);
        }
        foreach ($targetUsers as $u) {
            if (!empty($u['line_user_id'])) {
                $lineIds[] = trim($u['line_user_id']);
            }
        }
        foreach (array_unique(array_filter($lineIds)) as $lid) {
            $err = null;
            @sendLinePushMessage((string)$cfg['line_channel_token'], $lid, $textBody, $err);
        }
    }

    if ($emailOn) {
        $emails = [];
        foreach ($targetUsers as $u) {
            $em = trim($u['email'] ?? '');
            if ($em !== '' && filter_var($em, FILTER_VALIDATE_EMAIL)) {
                $emails[] = $em;
            }
        }
        foreach (array_unique($emails) as $to) {
            $err = null;
            @sendSmtpEmail($cfg, $to, $title, $htmlBody, $err);
        }
    }
}

/**
 * เพิ่มการแจ้งเตือนสำหรับผู้ใช้คนเดียว
 */
function addNotification($pdo, $user_id, $title, $message, $link = null, $ticket_id = null, $dispatchExternal = true) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO notifications (user_id, ticket_id, title, message, link, is_read, created_at)
            VALUES (?, ?, ?, ?, ?, 0, NOW())
        ");
        $stmt->execute([$user_id, $ticket_id, $title, $message, $link]);

        if ($dispatchExternal) {
            $uStmt = $pdo->prepare("SELECT id, fullname, email, line_user_id FROM users WHERE id = ? LIMIT 1");
            $uStmt->execute([$user_id]);
            $u = $uStmt->fetch(PDO::FETCH_ASSOC);
            if ($u) {
                dispatchExternalNotification($pdo, [$u], $title, $message, $link, false);
            }
        }
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * เพิ่มการแจ้งเตือนสำหรับผู้ใช้กลุ่มบทบาทเฉพาะ (เช่น Admin หรือ ช่าง ทั้งหมด)
 */
function addNotificationToRole($pdo, $role, $title, $message, $link = null, $ticket_id = null) {
    try {
        $stmt = $pdo->prepare("SELECT id, fullname, email, line_user_id FROM users WHERE role = ? AND status = 'active'");
        $stmt->execute([$role]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($users as $u) {
            addNotification($pdo, $u['id'], $title, $message, $link, $ticket_id, false);
        }

        $includeCentralLine = in_array($role, ['admin', 'technician'], true);
        dispatchExternalNotification($pdo, $users, $title, $message, $link, $includeCentralLine);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * นับจำนวนการแจ้งเตือนที่ยังไม่อ่าน
 */
function getUnreadNotificationCount($pdo, $user_id) {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$user_id]);
        return (int)$stmt->fetchColumn();
    } catch (PDOException $e) {
        return 0;
    }
}

/**
 * ดึงรายการแจ้งเตือนล่าสุด
 */
function getLatestNotifications($pdo, $user_id, $limit = 5) {
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM notifications
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $user_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * อ่านการแจ้งเตือนทั้งหมดของผู้ใช้
 */
function markAllNotificationsAsRead($pdo, $user_id) {
    try {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}
