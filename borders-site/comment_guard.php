<?php
/**
 * comment_guard.php
 * Shared comment hardening for Borders Literature Online.
 *
 * Written to be safe on PHP 5.3+ and on PHP 7/8. It does NOT touch the
 * database and does NOT use any mysql_* function, so it is independent of
 * whatever DB layer the calling page uses.
 *
 * HOW TO USE (three edits per page that has a comment form):
 *
 *   1. At the very top of the page, BEFORE any HTML is sent:
 *          <?php require_once('comment_guard.php'); ?>
 *
 *   2. In the form markup, replace the old static "add up this figures"
 *      image + input with:
 *          <?php echo cg_captcha_label(); ?>
 *          <input type="text" name="coding" id="coding" autocomplete="off" />
 *          <?php cg_hidden_fields(); ?>
 *
 *   3. In the insert handler, replace:
 *          if ($_POST['coding'] == 19) {
 *      with:
 *          $cg_errors = cg_validate();
 *          if (empty($cg_errors)) {
 *
 *   And wherever a stored comment is printed, wrap it:
 *          <?php echo cg_e($row['fname']); ?>
 *          <?php echo cg_text($row['commentin']); ?>
 *
 * @version 1.2
 */

if (!defined('CG_LOADED')) {

define('CG_LOADED', 1);

/* ------------------------------------------------------------------ *
 * Tunables — adjust these to taste.
 * ------------------------------------------------------------------ */

define('CG_MIN_SECONDS',   5);      // form must be open at least this long
define('CG_MAX_SECONDS',   7200);   // ...and not older than this (2 hours)
define('CG_MAX_PER_HOUR',  3);      // comments allowed per visitor per hour
define('CG_MAX_LINKS',     0);      // links allowed in a comment (0 = none)
define('CG_NAME_MAX',      60);
define('CG_MAIL_MAX',      120);
define('CG_BODY_MIN',      10);
define('CG_BODY_MAX',      3000);
define('CG_HONEYPOT',      'website'); // must stay empty; bots fill it in

/* Words that have no business in a literature comment. Case-insensitive,
   matched as substrings. Add your own as new spam waves appear. */
$GLOBALS['CG_BLOCKWORDS'] = array(
    'bitcoin', 'btc', 'ethereum', 'crypto', 'mining', 'binance', 'usdt',
    'wallet', 'airdrop', 'forex', 'casino', 'viagra', 'cialis', 'porn',
    'sex video', 'escort', 'loan offer', 'seo service', 'backlink',
    'buy followers', 'telegram.me', 'graph.org', 'bit.ly', 'tinyurl'
);

/* ------------------------------------------------------------------ *
 * Session bootstrap
 * ------------------------------------------------------------------ */

if (function_exists('session_status')) {
    if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
} elseif (session_id() === '') {
    @session_start();
}

/* ------------------------------------------------------------------ *
 * Output escaping — use these EVERYWHERE you print stored data.
 * ------------------------------------------------------------------ */

/**
 * Escape for HTML. This is the single most important function here:
 * it is what stops a stored <script> tag from ever executing.
 */
function cg_e($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/**
 * Escape a multi-line comment body and keep the line breaks readable.
 */
function cg_text($s) {
    return nl2br(cg_e($s));
}

/* ------------------------------------------------------------------ *
 * Token + captcha
 * ------------------------------------------------------------------ */

function cg_token() {
    if (empty($_SESSION['cg_token'])) {
        $_SESSION['cg_token'] = md5(uniqid(mt_rand(), true));
    }
    return $_SESSION['cg_token'];
}

/**
 * Build a fresh arithmetic question and remember the answer server-side.
 * Because the answer lives in the session and changes every page load,
 * a bot cannot record one correct value and replay it.
 */
function cg_new_captcha() {
    $a = mt_rand(2, 9);
    $b = mt_rand(2, 9);
    $_SESSION['cg_sum'] = $a + $b;
    return array($a, $b);
}

function cg_captcha_label() {
    $p = cg_new_captcha();
    return 'Anti-spam check: what is <strong>' . $p[0] . ' + ' . $p[1]
         . '</strong>?';
}

/**
 * Prints the hidden fields the guard needs. Call this inside the <form>.
 * The honeypot is visually hidden but present in the HTML: real people
 * never see it, automated scripts fill in every field they find.
 */
function cg_hidden_fields() {
    echo '<input type="hidden" name="cg_token" value="' . cg_e(cg_token()) . '" />';
    echo '<input type="hidden" name="cg_ts" value="' . time() . '" />';
    echo '<div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">';
    echo '<label for="' . CG_HONEYPOT . '">Leave this field empty</label>';
    echo '<input type="text" name="' . CG_HONEYPOT . '" id="' . CG_HONEYPOT
       . '" value="" tabindex="-1" autocomplete="off" />';
    echo '</div>';
}

/* ------------------------------------------------------------------ *
 * Helpers
 * ------------------------------------------------------------------ */

function cg_post($k) {
    return isset($_POST[$k]) ? (string) $_POST[$k] : '';
}

function cg_count_links($s) {
    $n = preg_match_all('~(https?://|www\.|\[url|<a\s)~i', $s, $m);
    return $n ? $n : 0;
}

/** Strip control characters that have no place in a comment. */
function cg_clean($s) {
    $s = str_replace(array("\r\n", "\r"), "\n", (string) $s);
    $s = preg_replace('~[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]~u', '', $s);
    return trim($s);
}

function cg_rate_ok() {
    $now  = time();
    $hits = isset($_SESSION['cg_hits']) ? $_SESSION['cg_hits'] : array();
    $keep = array();
    foreach ($hits as $t) { if ($now - $t < 3600) { $keep[] = $t; } }
    $_SESSION['cg_hits'] = $keep;
    return count($keep) < CG_MAX_PER_HOUR;
}

function cg_rate_record() {
    if (!isset($_SESSION['cg_hits'])) { $_SESSION['cg_hits'] = array(); }
    $_SESSION['cg_hits'][] = time();
}

/* ------------------------------------------------------------------ *
 * The main check
 * ------------------------------------------------------------------ */

/**
 * Validate a submitted comment.
 *
 * @return array  Empty array means the comment is acceptable.
 *                Otherwise a list of human-readable reasons.
 */
function cg_validate() {

    $errors = array();

    /* 1. Honeypot — silent, and the single most effective filter. */
    if (cg_post(CG_HONEYPOT) !== '') {
        $errors[] = 'Submission rejected.';
        return $errors;
    }

    /* 2. Token: proves the form was actually served to this visitor. */
    $sent = cg_post('cg_token');
    $held = isset($_SESSION['cg_token']) ? $_SESSION['cg_token'] : '';
    if ($held === '' || $sent === '' || $sent !== $held) {
        $errors[] = 'Your session expired. Please reload the page and try again.';
        return $errors;
    }

    /* 3. Time trap: humans do not fill a form in under five seconds,
          and do not submit one that has been sitting open for hours. */
    $ts  = (int) cg_post('cg_ts');
    $age = time() - $ts;
    if ($ts <= 0 || $age < CG_MIN_SECONDS) {
        $errors[] = 'That was submitted too quickly. Please try again.';
    } elseif ($age > CG_MAX_SECONDS) {
        $errors[] = 'This form has expired. Please reload the page.';
    }

    /* 4. Captcha: answer is generated per page load and held server-side. */
    $answer   = cg_post('coding');
    $expected = isset($_SESSION['cg_sum']) ? $_SESSION['cg_sum'] : null;
    if ($expected === null || $answer === ''
        || !preg_match('~^-?\d+$~', trim($answer))
        || (int) trim($answer) !== (int) $expected) {
        $errors[] = 'The anti-spam answer was not correct.';
    }
    unset($_SESSION['cg_sum']);   // one question, one use

    /* 5. Rate limit. */
    if (!cg_rate_ok()) {
        $errors[] = 'You have posted several comments recently. Please try later.';
    }

    /* 6. Field content. */
    $name = cg_clean(cg_post('fname'));
    $mail = cg_clean(cg_post('mail'));
    $body = cg_clean(cg_post('comments'));

    if ($name === '')                       { $errors[] = 'Please enter a display name.'; }
    if (strlen($name) > CG_NAME_MAX)        { $errors[] = 'That display name is too long.'; }
    if (cg_count_links($name) > 0)          { $errors[] = 'Links are not allowed in the name field.'; }

    if ($mail === '' || !filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($mail) > CG_MAIL_MAX)        { $errors[] = 'That email address is too long.'; }

    if (strlen($body) < CG_BODY_MIN)        { $errors[] = 'Please write a slightly longer comment.'; }
    if (strlen($body) > CG_BODY_MAX)        { $errors[] = 'That comment is too long.'; }
    if (cg_count_links($body) > CG_MAX_LINKS) {
        $errors[] = 'Links are not allowed in comments.';
    }

    /* 7. Anything that still smells like markup gets refused outright.
          Escaping on output already protects visitors; this keeps the
          database itself clean. */
    if ($body !== strip_tags($body) || $name !== strip_tags($name)) {
        $errors[] = 'HTML is not allowed in comments.';
    }

    /* 8. Blockword scan across every field at once. */
    $haystack = strtolower($name . ' ' . $mail . ' ' . $body);
    foreach ($GLOBALS['CG_BLOCKWORDS'] as $w) {
        if (strpos($haystack, strtolower($w)) !== false) {
            $errors[] = 'Submission rejected.';
            break;
        }
    }

    if (empty($errors)) {
        cg_rate_record();
        unset($_SESSION['cg_token']);   // token is single-use
    }

    return $errors;
}

/**
 * Safe replacement for the old
 *   $url = $_SERVER['HTTP_ORIGIN'] . $_SERVER['REQUEST_URI'];
 * pattern, which let a caller choose where your site redirects to.
 * This rebuilds the URL from values the server controls.
 */
function cg_self_url() {
    $https  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $scheme = $https ? 'https' : 'http';

    /* Host comes from the server's own config, never from a request header. */
    $host = isset($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] !== ''
          ? $_SERVER['SERVER_NAME']
          : 'bordersliteratureonline.net';

    /* Keep the path the visitor was actually on, so they return to the
       article they commented on rather than the bare script name. */
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
    $uri = str_replace('\\', '/', $uri);
    $uri = '/' . ltrim($uri, '/');          // force a local path
    if (strpos($uri, '//') === 0) {         // block protocol-relative //evil.com
        $uri = '/';
    }

    return $scheme . '://' . $host . $uri;
}

/**
 * Send the visitor back to the page they were on, carrying the reasons
 * their comment was refused. Replaces the old "books//error" dead end.
 */
function cg_fail_redirect($errors) {
    $_SESSION['cg_errors'] = is_array($errors) ? $errors : array((string) $errors);
    header('Location: ' . cg_self_url());
    exit;
}

/**
 * Print any refusal reasons, once. Call this next to the comment form.
 */
function cg_errors_html() {
    if (empty($_SESSION['cg_errors'])) { return ''; }
    $items = '';
    foreach ($_SESSION['cg_errors'] as $e) {
        $items .= '<li>' . cg_e($e) . '</li>';
    }
    unset($_SESSION['cg_errors']);
    return '<ul style="margin:0 0 12px 18px;padding:0;color:#990000;">' . $items . '</ul>';
}

} /* end CG_LOADED guard */
