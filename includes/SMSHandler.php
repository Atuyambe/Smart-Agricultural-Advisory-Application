<?php
/**
 * SMSHandler.php - Simulation of an SMS gateway
 */

class SMSHandler {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Formats and queues an advisory message into the pending_sms table.
     */
    public function queueSMS($phone, $message) {
        // Agricultural context localization and length limit (160 chars)
        $smsContent = "Kyera Farm Alert: " . $message;
        if (strlen($smsContent) > 160) {
            $smsContent = substr($smsContent, 0, 157) . "...";
        }

        try {
            $stmt = $this->pdo->prepare("INSERT INTO pending_sms (phone, message, status) VALUES (?, ?, 'pending')");
            return $stmt->execute([$phone, $smsContent]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Logs the advisory to the history table.
     */
    public function logAdvisory($farmerId, $alert) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO advisory_log (farmer_id, alert_type, message, severity) VALUES (?, ?, ?, ?)");
            return $stmt->execute([
                $farmerId,
                $alert['type'],
                $alert['message'],
                $alert['severity']
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
