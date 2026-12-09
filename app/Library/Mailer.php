<?php
namespace App\Library;

use App\Core\Configure;
use App\Core\HttpException;
use App\Core\Util\EmailAddress;
use PHPMailer\PHPMailer\PHPMailer;

/**
 * 邮件发送者
 */
class Mailer
{
    protected static ?self $instance = null;

    protected string $subject = "";
    protected string $body    = "";
    protected array  $to      = [];

    public function __construct(
        protected string $host,
        protected string $port,
        protected string $secure,
        protected string $user_name,
        protected string $password,
        protected string $from_name,
        protected string $from
    ) {
    }

    // 初始化
    protected function buildDriver()
    {
        $mailer = new PHPMailer(true);
        $mailer->isSMTP();
        $mailer->Host       = $this->host;
        $mailer->SMTPAuth   = true;
        $mailer->Username   = $this->user_name;
        $mailer->Password   = $this->password;
        $mailer->SMTPSecure = $this->secure; // ssl
        $mailer->Port       = $this->port;
        $mailer->From       = $this->from ? $this->from : $this->user_name;
        $mailer->FromName   = $this->from_name;
        $mailer->CharSet    = 'UTF-8';
        $mailer->Encoding   = 'base64';
        $mailer->isHTML(true);
        return $mailer;
    }

    // 设置标题
    public function setSubject(string $subject)
    {
        $this->subject = trim($subject);
    }

    // 设置邮件内容
    public function setBody(string $body)
    {
        $this->body = trim($body);
    }

    // 设置接收邮箱
    public function addTo(string $email)
    {
        $email = trim(strtolower($email));
        if (EmailAddress::validate($email)) {
            if (!in_array($email, $this->to)) {
                $this->to[] = $email;
            }
        } else {
            throw new HttpException("Invalid email address!");
        }
    }

    // 发送邮件
    public function send()
    {
        $mailer = $this->buildDriver();
        foreach ($this->to as $email) {
            $mailer->addAddress($email, '');
        }
        $mailer->Subject = $this->subject;
        $mailer->Body = $this->document();
        if ($mailer->send()) {
            return true;
        }
        throw new HttpException("Email send failed! ".$mailer->ErrorInfo);
    }

    // 邮件文档格式
    private function document()
    {
        return <<<HTML
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>{$this->subject}</title>
    </head>
    <body>{$this->body}</body>
</html>
HTML;
    }

    public static function instance()
    {
        if (is_null(static::$instance)) {
            $configs = Configure::get("mailer");
            $key = $configs['default'];
            if (!isset($configs['drivers'][$key])) {
                throw new HttpException("Mailer config error [$key]!");
            }

            $args = $configs['drivers'][$key];
            static::$instance = new self(
                $args['host'],
                $args['port'],
                $args['secure'],
                $args['user_name'],
                $args['password'],
                $args['from_name'],
                $args['from']
            );
        }
        return static::$instance;
    }
}
