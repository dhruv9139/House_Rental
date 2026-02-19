<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
include('./db_connect.php');
ob_start();
if(!isset($_SESSION['system'])){
	$system = $conn->query("SELECT * FROM system_settings limit 1")->fetch_array();
	foreach($system as $k => $v){
		$_SESSION['system'][$k] = $v;
	}
}
ob_end_flush();
?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?php echo $_SESSION['system']['name'] ?></title>
 	
  <?php include('./header.php'); ?>
  <?php 
  if(isset($_SESSION['login_id']))
  header("location:index.php?page=home");
  ?>
</head>
<style>
  :root {
    --primary-color: #007bff;
    --primary-dark: #0056b3;
    --secondary-color: #6c757d;
    --light-color: #f8f9fa;
    --dark-color: #343a40;
    --success-color: #28a745;
    --danger-color: #dc3545;
    --border-radius: 8px;
    --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    --transition: all 0.3s ease;
  }

  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  body {
    width: 100%;
    height: 100vh;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }

  .login-container {
    display: flex;
    width: 90%;
    max-width: 1000px;
    height: 600px;
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: var(--box-shadow);
    animation: fadeIn 0.8s ease;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .login-left {
    flex: 1;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 2rem;
    position: relative;
    overflow: hidden;
  }

  .login-left::before {
    content: "";
    position: absolute;
    width: 200%;
    height: 200%;
    background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,128L48,144C96,160,192,192,288,186.7C384,181,480,139,576,138.7C672,139,768,181,864,181.3C960,181,1056,139,1152,128C1248,117,1344,139,1392,149.3L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
    background-size: cover;
    animation: wave 12s linear infinite;
    opacity: 0.3;
  }

  @keyframes wave {
    0% { transform: translateX(0) translateY(0); }
    50% { transform: translateX(-25%) translateY(-15%); }
    100% { transform: translateX(0) translateY(0); }
  }

  .login-left-content {
    position: relative;
    z-index: 2;
    text-align: center;
  }

  .system-logo {
    font-size: 4rem;
    margin-bottom: 1rem;
    color: white;
    background: rgba(255, 255, 255, 0.2);
    width: 120px;
    height: 120px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
  }

  .system-name {
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  }

  .system-tagline {
    font-size: 1.1rem;
    opacity: 0.9;
    max-width: 80%;
    margin: 0 auto;
    line-height: 1.6;
  }

  .login-right {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 2rem;
    background: white;
  }

  .login-card {
    width: 100%;
    max-width: 400px;
    padding: 2.5rem;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    background: white;
  }

  .login-header {
    text-align: center;
    margin-bottom: 2rem;
  }

  .login-title {
    font-size: 1.8rem;
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 0.5rem;
  }

  .login-subtitle {
    color: var(--secondary-color);
    font-size: 0.95rem;
  }

  .form-group {
    margin-bottom: 1.5rem;
    position: relative;
  }

  .form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: var(--dark-color);
    transition: var(--transition);
  }

  .form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid #ddd;
    border-radius: var(--border-radius);
    font-size: 1rem;
    transition: var(--transition);
  }

  .form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
  }

  .btn {
    display: block;
    width: 100%;
    padding: 0.75rem;
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: var(--border-radius);
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
  }

  .btn:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
  }

  .btn:active {
    transform: translateY(0);
  }

  .alert {
    padding: 0.75rem 1rem;
    border-radius: var(--border-radius);
    margin-bottom: 1rem;
    font-size: 0.9rem;
  }

  .alert-danger {
    background-color: rgba(220, 53, 69, 0.1);
    color: var(--danger-color);
    border: 1px solid rgba(220, 53, 69, 0.2);
  }

  .additional-options {
    margin-top: 1.5rem;
    text-align: center;
    font-size: 0.9rem;
    color: var(--secondary-color);
  }

  .additional-options a {
    color: var(--primary-color);
    text-decoration: none;
    transition: var(--transition);
  }

  .additional-options a:hover {
    text-decoration: underline;
  }

  /* Responsive Design */
  @media (max-width: 768px) {
    .login-container {
      flex-direction: column;
      height: auto;
      margin: 1rem;
    }
    
    .login-left {
      padding: 2rem 1rem;
      min-height: 250px;
    }
    
    .system-name {
      font-size: 1.8rem;
    }
    
    .system-tagline {
      font-size: 1rem;
    }
    
    .login-card {
      padding: 2rem 1.5rem;
    }
  }

  @media (max-width: 480px) {
    .login-card {
      padding: 1.5rem 1rem;
      box-shadow: none;
    }
    
    .system-name {
      font-size: 1.5rem;
    }
    
    .system-logo {
      font-size: 3rem;
      width: 90px;
      height: 90px;
    }
  }

  /* Loading animation */
  .btn-loading {
    position: relative;
    color: transparent;
  }

  .btn-loading::after {
    content: "";
    position: absolute;
    width: 20px;
    height: 20px;
    top: 50%;
    left: 50%;
    margin-left: -10px;
    margin-top: -10px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: white;
    animation: spin 1s ease-in-out infinite;
  }

  @keyframes spin {
    to { transform: rotate(360deg); }
  }
</style>

<body>
  <div class="login-container">
    <div class="login-left">
      <div class="login-left-content">
        <div class="system-logo">
          <i class="icofont-blood-drop"></i>
        </div>
        <h1 class="system-name"><?php echo $_SESSION['system']['name'] ?></h1>
        <p class="system-tagline">Secure access to our management system. Please login to continue.</p>
      </div>
    </div>
    
    <div class="login-right">
      <div class="login-card">
        <div class="login-header">
          <h2 class="login-title">Welcome To Our Website</h2>
          <p class="login-subtitle">Sign in to your account</p>
        </div>
        
        <form id="login-form">
          <div class="form-group">
            <label for="username" class="form-label">Username</label>
            <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required>
          </div>
          
          <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
          </div>
          
          <button type="submit" class="btn">Login</button>
          
          <div class="additional-options">
            <p><a href="#">Forgot your password?</a></p>
          </div>
        </form>
      </div>
    </div>
  </div>

  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>
</body>

<script>
  $('#login-form').submit(function(e){
    e.preventDefault()
    const submitBtn = $(this).find('button[type="submit"]');
    submitBtn.addClass('btn-loading').attr('disabled', true);
    
    if($(this).find('.alert-danger').length > 0) {
      $(this).find('.alert-danger').remove();
    }
    
    $.ajax({
      url: 'ajax.php?action=login',
      method: 'POST',
      data: $(this).serialize(),
      error: err => {
        console.log(err);
        submitBtn.removeClass('btn-loading').attr('disabled', false);
      },
      success: function(resp) {
        if(resp == 1) {
          // Add success animation before redirect
          submitBtn.removeClass('btn-loading').html('Success!');
          setTimeout(() => {
            location.href = 'index.php?page=home';
          }, 500);
        } else {
          $('#login-form').prepend('<div class="alert alert-danger">Username or password is incorrect.</div>');
          submitBtn.removeClass('btn-loading').attr('disabled', false);
          
          // Add shake animation to form on error
          $('.login-card').css('animation', 'shake 0.5s ease');
          setTimeout(() => {
            $('.login-card').css('animation', '');
          }, 500);
        }
      }
    })
  });

  // Add shake animation for login errors
  const style = document.createElement('style');
  style.textContent = `
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
      20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
  `;
  document.head.appendChild(style);
</script>
</html>