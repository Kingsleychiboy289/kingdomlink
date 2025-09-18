<?php
require_once __DIR__ . '/../config/database.php';

class Auth {
  // Register new user
  public static function register($name, $email, $password) {
    global $pdo;

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
      return ['status' => 'error', 'message' => 'Email already registered.'];
    }

    // Hash password and insert user
    $hashed = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $hashed]);

    // Auto-login the user after registration
    $userId = $pdo->lastInsertId();
    $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
    $_SESSION['user'] = $user;

    return ['status' => 'success', 'user' => $user];
  }

  // Login existing user
  public static function login($email, $password) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
      unset($user['password']); // Remove password for security

      if (session_status() === PHP_SESSION_NONE) {
        session_start();
      }

      $_SESSION['user'] = $user;

      return ['status' => 'success', 'user' => $user];
    }

    return ['status' => 'error', 'message' => 'Invalid email or password.'];
  }

  // Logout user
  public static function logout() {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
    session_destroy();
    return ['status' => 'success', 'message' => 'Logged out successfully.'];
  }
}
