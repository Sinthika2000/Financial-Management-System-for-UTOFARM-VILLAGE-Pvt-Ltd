<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div id="sidebar-wrapper">
      <div class="sidebar-heading p-3" style="font-size: 31px; font-weight: 800; color: #122a8c;">Uto-Farm</div>
  
      <div class="d-flex align-items-center mb-4">
        <div class="position-relative">
          <img class="rounded-circle" src="images/p.jpg" alt="" style="width: 80px; height: 80px;">
        </div>
        <div class="ms-3" style="margin-left: 20px; color: black; font-weight: 800;">
          <?php
          session_start();
          
          // Check if user is logged in
          if (isset($_SESSION['user_id'])) {
              // Connect to the database
              $conn = new mysqli('localhost', 'root', '', 'financial_management');
              
              // Check connection
              if ($conn->connect_error) {
                  die("Connection failed: " . $conn->connect_error);
              }
              
              // Prepare and bind
              $stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
              $stmt->bind_param("i", $_SESSION['user_id']);
              $stmt->execute();
              $stmt->store_result();
              
              if ($stmt->num_rows > 0) {
                  $stmt->bind_result($username);
                  $stmt->fetch();
                  
                  echo "<h6 class='mb-0'>$username</h6>";
              } else {
                  echo "<h6 class='mb-0'>User</h6>";
              }
              
              $stmt->close();
              $conn->close();
          } else {
              echo "<h6 class='mb-0'>Guest</h6>";
          }
          ?>
          <span>Admin</span>
          <a href="index.php"><button class="logout-button">
              <i class="fas fa-sign-out-alt"></i> Logout
            </button></a>
        </div>
      </div>
 
  
      <div class="list-group list-group-flush">
  
        <a href="dashbord.php" class="list-group-item list-group-item-action">
          <span class="icon-circle"><i class="fas fa-tachometer-alt"></i></span>Dashboard
        </a>
        <a href="income.php" class="list-group-item list-group-item-action">
          <span class="icon-circle"><i class="fas fa-dollar-sign"></i></span>Income
        </a>
  
  
        <a href="expense.php" class="list-group-item list-group-item-action"><span class="icon-circle">
            <i class="fas fa-money-bill-wave"></i>
          </span>
          Expense
        </a>
        <a href="add_employee.php" class="list-group-item list-group-item-action"><span class="icon-circle">
            <i class="fas fa-user-tie"></i>
          </span>
          Employee
        </a>
        <a href="inventory.php" class="list-group-item list-group-item-action"><span class="icon-circle">
            <i class="fas fa-archive"></i>
          </span>
          Inventory
        </a>
        <!-- <a href="cashflow_form.php" class="list-group-item list-group-item-action"><span class="icon-circle">
            <i class="fas fa-chart-bar"></i>
          </span>
          Reports
        </a> -->
        <a href="#" class="list-group-item list-group-item-action dropdown-toggle" id="reportsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
    <span class="icon-circle">
      <i class="fas fa-chart-bar"></i>
    </span>
    Reports
  </a>
  <ul class="dropdown-menu" aria-labelledby="reportsDropdown">
    <li><a class="dropdown-item" href="cashflow_form.php">Cash Flow Statement</a></li>
    <li><a class="dropdown-item" href="income_statement_report.php">Income Statement</a></li>
    <li><a class="dropdown-item" href="balance_sheet.php">Balance Sheet</a></li>
  </ul>
        <a href="predict_business.php" class="list-group-item list-group-item-action"><span class="icon-circle">
            <i class="fas fa-flask"></i>
          </span>
          Test
        </a>
        <a href="calender.php" class="list-group-item list-group-item-action"><span class="icon-circle">
            <i class="fas fa-calendar-alt"></i>
          </span>
          Calendar
        </a>
      </div>
      <div class="d-flex justify-content-center">
          <a href="login.php" class="w-100">
              <button class="register-button btn btn-primary w-100 text-center d-flex align-items-center justify-content-center">
              <i class="fas fa-user-plus mr-2"></i> Create New Account
              </button>
          </a>
      </div>



    </div>
    <!-- /#sidebar-wrapper -->
  
    <!-- Page Content -->
    <div id="page-content-wrapper">
  
      <nav class="navbar navbar-expand navbar-dark sticky-top">
        <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
        </a>
        <a href="#" class="sidebar-toggler flex-shrink-0" id="menu-toggle">
          <i class="fa fa-bars"></i>
        </a>
      
      </nav>
  
  
      <script>
        document.getElementById("menu-toggle").addEventListener("click", function () {
          document.getElementById("wrapper").classList.toggle("toggled");
        });
      </script>
  <!-- Bootstrap JS (Make sure this is included in your page) -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>
  
  
      <!-- Navbar End -->