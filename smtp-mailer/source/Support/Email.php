<?php

namespace Source\Support;

use PHPMailer\PHPMailer\PHPMailer;

use Exception;
use stdClass;

/**
 * Class Email
 * @package Source\Support
 */
class Email
{
    /** @var \PHPMailer\PHPMailer\PHPMailer **/
    private PHPMailer $mail;

    /** @var Exception|null **/
    private ?Exception $error = null;

    /** @var stdClass **/
    private stdClass $data;

    /**
     * Email constructor.
     */
    public function __construct()
    {
        $this->mail = new PHPMailer(true);
        $this->data = new stdClass();

        $this->mail->isSMTP();
        $this->mail->isHTML();
        $this->mail->setLanguage("br");

        $this->mail->SMTPAuth = true;
        $this->mail->SMTPSecure = "tls";
        $this->mail->CharSet = "utf-8";

        $this->mail->Host = MAIL["host"];
        $this->mail->Port = MAIL["port"];
        $this->mail->Username = MAIL["user"];
        $this->mail->Password = MAIL["passwd"];

    }

    /**
     * Add email data
     * @param string $subject
     * @param string $body
     * @param string $recipientName
     * @param string $recipientEmail
     * @return Email
     */
    public function add(string $subject, string $body, string $recipientName, string $recipientEmail): Email
    {
        $this->data->subject = $subject;
        $this->data->body = $body;
        $this->data->recipientName = $recipientName;
        $this->data->recipientEmail = $recipientEmail;

        return $this;
    }

    /**
     * Attach a file to the email
     * @param string $filePath
     * @param string $fileName
     * @return Email
     */
    public function attach(string $filePath, string $fileName): Email
    {
        $this->data->attach[$filePath] = $fileName;
        return $this;
    }

    /**
     * Embed an inline image, referenced in the HTML as src="cid:{$cid}"
     * @param string $filePath
     * @param string $cid
     * @return Email
     */
    public function embed(string $filePath, string $cid): Email
    {
        $this->data->embed[$cid] = $filePath;

        return $this;
    }

    /**
     * Send the email
     * @param string $fromEmail
     * @param string $fromName
     * @return bool
     */
    public function send(string $fromEmail = MAIL["from_email"], string $fromName = MAIL["from_name"]): bool
    {
        try {
            $this->mail->Subject = $this->data->subject;
            $this->mail->msgHTML($this->data->body);

            $this->mail->addAddress($this->data->recipientEmail, $this->data->recipientName);
            $this->mail->setFrom($fromEmail, $fromName);

            if (!empty($this->data->attach)) {
                foreach ($this->data->attach as $filePath => $fileName) {
                    $this->mail->addAttachment($filePath, $fileName);
                }
            }
            if (!empty($this->data->embed)) {
                foreach ($this->data->embed as $cid => $filePath) {
                    $this->mail->addEmbeddedImage($filePath, $cid);
                }
            }

            return $this->mail->send();
        } catch (Exception $exception) {
            $this->error = $exception;
            return false;
        }
    }

    /**
     * Get the last error, if any
     * @return Exception|null
     */
    public function error(): ?Exception
    {
        return $this->error;
    }
}
