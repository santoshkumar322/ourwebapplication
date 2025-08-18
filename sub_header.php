<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Header Section</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Top Sub Header */
    .sub-header {
      background: #f8f9fa;  /* Light gray background */
      font-size: 14px;
      padding: 5px 20px;
      border-bottom: 1px solid #ddd;
    }
    .sub-header div {
      color: #333;
    }

    /* Main Header */
    #header {
      background: #fff; /* White background for main header */
      padding: 10px 20px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      position: sticky;
      top: 0; 
      z-index: 999;
    }
    #header .navmenu ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: 20px;
    }
    #header .navmenu a {
      text-decoration: none;
      font-weight: 600;
      color: #000;
    }
    #header .navmenu a.active {
      color: #007bff; /* Active link color */
    }
  </style>
</head>
<body class="index-page">


  <!-- Sub Header -->
  <div class="sub-header">
    <div class="container d-flex justify-content-between">
      <div>📞 Call us: +91-9392976566</div>
      <div>📧 Email: info@codifynext.com</div>
    </div>
  </div>

  <!-- Main Header -->
  <header id="header" class="d-flex align-items-center">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <!-- Logo -->
      <a href="index.php" class="logo d-flex align-items-center me-auto">
        <h1 class="sitename">Strategy</h1>
      </a>

      <!-- Nav Menu -->
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php" class="active">HOME</a></li>
          <li><a href="#about">ABOUT US</a></li>
          <li><a href="service_details.php">SERVICES</a></li>
          <li><a href="#solutions">SOLUTIONS</a></li>
          <li><a href="#portfolio">PORTFOLIO</a></li>
          <li><a href="blog.php">BLOGS</a></li>
          <li><a href="forms/contact.php">CONTACT US</a></li>
        </ul>
      </nav>

      <!-- Button -->
      <a class="btn btn-primary" href="#about">GET A QUOTE</a>
    </div>
  </header>

</body>
</html>
