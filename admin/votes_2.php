<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        voters not casting their vote.
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Votes</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <?php
        if(isset($_SESSION['error'])){
          echo "
            <div class='alert alert-danger alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-warning'></i> Error!</h4>
              ".$_SESSION['error']."
            </div>
          ";
          unset($_SESSION['error']);
        }
        if(isset($_SESSION['success'])){
          echo "
            <div class='alert alert-success alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-check'></i> Success!</h4>
              ".$_SESSION['success']."
            </div>
          ";
          unset($_SESSION['success']);
        }
      ?>
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header with-border">
              <a href="#reset" data-toggle="modal" class="btn btn-danger btn-sm btn-flat"><i class="fa fa-refresh"></i> Reset</a>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th class="hidden"></th>
                  
                  
                    <th>Name</th>
                    <th>SSN</th>
                    <th>Governorate</th>
                    <th>mobile</th>
                    <th>Tools</th>
                 
                </thead>
                <tbody>
                  <?php
                   $sql = "SELECT voters.ssn As SSN,voters.firstname AS firstname ,voters.Governorate AS Governorate,voters.mobile AS mobile
                     FROM voters LEFT OUTER JOIN votes 
                   ON voters.id = votes.voters_id WHERE votes.voters_id IS NULL";
                    $query = $conn->query($sql);
                    while($row = $query->fetch_assoc())
                    {
                     echo "
                        <tr>
                          <td>".$row['firstname']."</td>
                          <td>".$row['SSN']."</td>
                          <td>".$row['Governorate']."</td>
                            <td>".$row['mobile']."</td>
                            <td>
                            <button class='btn btn-primary mb1 bg-green' data-id='".$row['mobile']."'><i class='fa fa-phone'></i> call</button>
                            </td>
                            
                          
                          
                          
                        </tr>
                      ";
                    }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>   
  </div>
    
  <?php include 'includes/footer.php'; ?>
  
</div>
<?php include 'includes/scripts.php'; ?>

</body>

</html>
