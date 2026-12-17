<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail  = '';
    public string $fromName   = '';
    public string $recipients = '';

    /**
     * The "user agent"
     */
    public string $userAgent = 'CodeIgniter';

    /**
     * The mail sending protocol: mail, sendmail, smtp
     */
    public string $protocol = 'mail';

    /**
     * The server path to Sendmail.
     */
    public string $mailPath = '/usr/sbin/sendmail';

    /**
     * SMTP Server Address
     */
   // public string $SMTPHost = 'sg2plzcpnl479130.prod.sin2.secureserver.net';
    //  public string $SMTPHost = 'pixoustech.com';
    
    public string $SMTPHost = 'smtp.gmail.com';
   

    /**
     * SMTP Username
     */
   // public string $SMTPUser = 'etendertahdco@gmail.com';
    public string $SMTPUser = 'mail@iei.tahdco.com';
  //  public string $SMTPUser = 'meet@pixous.tech';
   

    /**
     * SMTP Password
     */
//    public string $SMTPPass = '259445805';
    //public string $SMTPPass = '=b-&G*jd&uP#'; 
     //public string $SMTPPass = 'Mj2u===kFnR]'; // notifications@pixoustech
    public string $SMTPPass = 'vtqmzhadcvclerjy'; // 'mail@iei.tahdco.com';
  //  public string $SMTPPass = 'Pixous@2022'; // 'meet@pixous.tech';
    
    /**
     * SMTP Port
     */
   // public int $SMTPPort = 25;
   public int $SMTPPort = 465;
   
    //public int $SMTPPort = 587;

    /**
     * SMTP Timeout (in seconds)
     */
    public int $SMTPTimeout = 5;

    /**
     * Enable persistent SMTP connections
     */
    public bool $SMTPKeepAlive = false;

    /**
     * SMTP Encryption. Either tls or ssl
     */
    public string $SMTPCrypto = 'ssl';

    /**
     * Enable word-wrap
     */
    public bool $wordWrap = true;

    /**
     * Character count to wrap at
     */
    public int $wrapChars = 76;

    /**
     * Type of mail, either 'text' or 'html'
     */
    public string $mailType = 'html';

    /**
     * Character set (utf-8, iso-8859-1, etc.)
     */
    public string $charset = 'utf-8';

    /**
     * Whether to validate the email address
     */
    public bool $validate = false;

    /**
     * Email Priority. 1 = highest. 5 = lowest. 3 = normal
     */
    public int $priority = 3;

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     */
    public string $CRLF = "\r\n";

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     */
    public string $newline = "\r\n";

    /**
     * Enable BCC Batch Mode.
     */
    public bool $BCCBatchMode = false;

    /**
     * Number of emails in each BCC batch
     */
    public int $BCCBatchSize = 200;

    /**
     * Enable notify message from server
     */
    public bool $DSN = false;
}
