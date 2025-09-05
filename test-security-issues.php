<?php
/**
 * Security Test File for Plugin Scanner
 * 
 * This file contains various security issues to test all scanning engines:
 * - Hardcoded secrets/passwords
 * - SQL injection vulnerabilities
 * - XSS vulnerabilities
 * - Dangerous function usage
 * - WordPress coding standard violations
 * - PHP compatibility issues
 * 
 * @package SecurityTestSuite
 * @version 1.0.0
 */

// 1. HARDCODED SECRETS (Should trigger: Basic secrets, Secretlint, Gitleaks)
define('DB_PASSWORD', 'super_secret_password_123');
$api_key = 'sk-1234567890abcdef1234567890abcdef';
$aws_secret = 'AKIAIOSFODNN7EXAMPLE';
$github_token = 'ghp_1234567890abcdef1234567890abcdef12345678';
$jwt_secret = 'my-super-secret-jwt-key-that-should-not-be-hardcoded';

// 2. SQL INJECTION VULNERABILITIES (Should trigger: Basic patterns, Semgrep, PHP AST)
function vulnerable_user_query($user_id) {
    global $wpdb;
    
    // Direct SQL injection - no sanitization
    $query = "SELECT * FROM users WHERE id = " . $_GET['id'];
    $results = $wpdb->get_results($query);
    
    // Another SQL injection with POST data
    $sql = "UPDATE users SET name = '" . $_POST['name'] . "' WHERE id = $user_id";
    $wpdb->query($sql);
    
    return $results;
}

// 3. XSS VULNERABILITIES (Should trigger: Basic patterns, Semgrep, PHP AST)
function display_user_content() {
    // Direct output without escaping
    echo $_GET['message'];
    echo $_POST['content'];
    
    // Another XSS vulnerability
    $user_input = $_REQUEST['data'];
    print $user_input;
    
    // WordPress specific XSS
    echo '<div>' . $_GET['title'] . '</div>';
}

// 4. DANGEROUS FUNCTION USAGE (Should trigger: PHP AST, Semgrep)
function execute_user_code() {
    // Code execution vulnerabilities
    eval($_POST['code']);
    exec($_GET['command']);
    system($_REQUEST['cmd']);
    shell_exec($_POST['shell']);
    
    // File inclusion vulnerabilities
    include $_GET['file'];
    require $_POST['path'];
    
    // Deserialization vulnerability
    $data = unserialize($_POST['serialized_data']);
    
    return $data;
}

// 5. WORDPRESS CODING STANDARDS VIOLATIONS (Should trigger: PHPCS with WPCS)

// Missing spaces around operators
$result=$a+$b*$c;

// Wrong array syntax for older PHP versions
$array = [
    'key1' => 'value1',
    'key2' => 'value2'
];

// Incorrect indentation and spacing
class TestClass{
public function badMethod(){
if($condition){
$var='test';
}
}
}

// Missing documentation
function undocumented_function($param) {
    return $param * 2;
}

// 6. PHP COMPATIBILITY ISSUES (Should trigger: PHPCompatibility)

// PHP 7+ features that won't work in older versions
function test_php7_features() {
    // Null coalescing operator (PHP 7.0+)
    $username = $_GET['user'] ?? 'guest';
    
    // Spaceship operator (PHP 7.0+)
    $result = $a <=> $b;
    
    // Anonymous class (PHP 7.0+)
    $util = new class {
        public function getValue() {
            return 42;
        }
    };
    
    return $util;
}

// 7. MORE SECURITY ISSUES

// Weak cryptography
function weak_encryption($data) {
    // MD5 is cryptographically broken
    $hash = md5($data);
    
    // Weak random number generation
    $token = rand();
    
    return $hash . $token;
}

// File upload vulnerability
function handle_file_upload() {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    
    // No validation of file type or content
    move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);
}

// Path traversal vulnerability
function read_file($filename) {
    // No path validation
    $content = file_get_contents($_GET['file']);
    return $content;
}

// 8. WORDPRESS SPECIFIC VULNERABILITIES

// Missing nonce verification
function process_form_data() {
    if (isset($_POST['action'])) {
        // No nonce check - CSRF vulnerability
        update_option('my_option', $_POST['value']);
    }
}

// Missing capability check
function admin_action() {
    // No capability check
    if (isset($_POST['delete_all'])) {
        // Dangerous action without proper authorization
        $wpdb->query("DELETE FROM wp_posts");
    }
}

// Direct database access without $wpdb->prepare()
function get_user_posts($user_id) {
    global $wpdb;
    
    // Should use $wpdb->prepare()
    $posts = $wpdb->get_results("SELECT * FROM wp_posts WHERE post_author = $user_id");
    return $posts;
}

// 9. INFORMATION DISCLOSURE

// Debug information exposure
function debug_info() {
    // Exposing sensitive information
    phpinfo();
    var_dump($_SERVER);
    print_r($GLOBALS);
}

// Error reporting that could expose paths
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 10. ADDITIONAL WORDPRESS VIOLATIONS

// Incorrect hook usage
add_action('init', 'my_function');
function my_function() {
    // Function defined after hook registration
    echo 'Hello World';
}

// Missing text domain
echo __('Hello World');

// Direct superglobal access
$user_data = $_POST;
$query_vars = $_GET;

// 11. MORE DANGEROUS PATTERNS

// Command injection
$output = shell_exec('ls -la ' . $_GET['directory']);

// LDAP injection
$filter = "(&(objectClass=user)(name=" . $_POST['username'] . "))";

// XML External Entity (XXE)
$xml = simplexml_load_string($_POST['xml_data']);

// 12. TIMING ATTACK VULNERABILITY
function verify_password($input, $correct) {
    // Vulnerable to timing attacks - should use hash_equals()
    return $input === $correct;
}

// 13. SESSION SECURITY ISSUES
session_start();
$_SESSION['user_id'] = $_GET['id']; // Session fixation vulnerability

// 14. CROSS-SITE REQUEST FORGERY (CSRF)
if ($_POST['action'] == 'delete_user') {
    // No CSRF protection
    wp_delete_user($_POST['user_id']);
}

// 15. INSECURE DIRECT OBJECT REFERENCE
function get_user_profile($user_id) {
    // No authorization check
    return get_user_meta($user_id);
}

// End of test file
?>
