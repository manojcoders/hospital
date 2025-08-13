<?php
require_once("ajax/header.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
$qry = mysqli_query($conn, "SELECT * FROM security WHERE status='1' AND security_id='$SessionUserId'") or die(mysqli_error($conn));
$ProfileData=mysqli_fetch_object($qry);
// $_SESSION["id"] = 1; // User's session
// $sessionId = $_SESSION["id"];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM security WHERE security_id = $SessionUserId"));

if(isset($_FILES["image"]["name"])){
  $id = $_POST["id"];
  $name = $_POST["name"];

  $imageName = $_FILES["image"]["name"];
  $imageSize = $_FILES["image"]["size"];
  $tmpName = $_FILES["image"]["tmp_name"];

  // Image validation
  $validImageExtension = ['jpg', 'jpeg', 'png'];
  $imageExtension = explode('.', $imageName);
  $imageExtension = strtolower(end($imageExtension));
  if (!in_array($imageExtension, $validImageExtension)){
    echo
    "
    <script>
      alert('Invalid Image Extension');
      document.location.href = '';
    </script>
    ";
  }
  elseif ($imageSize > 1500000){
    echo
    "
    <script>
      alert('Image Size Is Too Large');
      document.location.href = '';
    </script>
    ";
  }
  else{
    $newImageName = $name . " - " . date("Y.m.d") . " - " . date("h.i.sa"); // Generate new image name
    $newImageName .= '.' . $imageExtension;
    $query = "UPDATE security SET image_url = '$newImageName' WHERE security_id = $SessionUserId";
    mysqli_query($conn, $query);
    move_uploaded_file($tmpName, 'img/' . $newImageName);
    echo
    "
    <script>
    document.location.href = '';
    </script>
    ";
  }
}

?>
<style>
    .upload{
    width: 125px;
    position: relative;
    margin: auto;
    text-align: center;
    }

    .upload img{
    border-radius: 50%;
    border: 4px solid #6777EE;
    }

    .upload .round{
    position: absolute;
    bottom: 0;
    right: 20px;
    background: #6777EE;
    width: 25px;
    height: 25px;
    line-height: 27px;
    text-align: center;
    border-radius: 50%;
    overflow: hidden;
    }
    .upload .round input[type = "file"]{
    position: absolute;
    transform: scale(2);
    opacity: 0;
    }

    input[type=file]::-webkit-file-upload-button{
        cursor: pointer;
    }

    .section .section-title {
        font-size: 18px;
        color: #191d21;
        font-weight: 600;
        position: relative;
        margin: 0px 0 0px 0;
    }

    .tab-bordered .tab-pane {
        padding: 0px;
        border: 1px solid #ededed;
        margin-top: 0px;
    }
    .signature-wrapper:hover #deleteSignatureIcon {
    display: inline-block !important;
}
</style>
<div class="main-content" style="min-height: 355px;">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Profile</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li>
            <!-- <li class="breadcrumb-item">Other Pages</li> -->
            <li class="breadcrumb-item">Profile</li>
        </ul>
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-4">
                    <div class="card author-box">
                        <div class="card-body">
                            <div class="author-box-center">
                            <form class="form" id = "form" action="" enctype="multipart/form-data" method="post">
                                <div class="upload">
                                    <?php
                                    $id = $user["id"];
                                    $name = $user["name"];
                                    $image = $user["image"];
                                    $ProfileImage = $ProfileData->image_url;
                                    ?>
                                    <img src="img/<?= $ProfileImage  ?>" width = 125 height = 125 title="<?= $ProfileImage  ?>">
                                    <div class="round">
                                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                                    <input type="hidden" name="name" value="<?php echo $name; ?>">
                                    <input type="file" name="image" id = "image" accept=".jpg, .jpeg, .png">
                                    <i class = "fa fa-camera" style = "color: #fff;"></i>
                                    </div>
                                </div>
                            </form>
                                <div class="clearfix"></div>
                                <div class="author-box-name mb-3 mt-2">
                                    <a href="#"><?= $ProfileData->admin_name?></a>
                                </div>
                                <?php
                                    $qry1 = mysqli_query($conn, "SELECT * FROM roles WHERE role_id='$SessionRoleId'") or die(mysqli_error($conn));
                                    $res1 = mysqli_fetch_object($qry1);
                                ?>

                                <!-- <div class="author-box-job mb-1"><?= $res1->role_name ?></div> -->
                                <?php
                                    $qry = mysqli_query($conn, "SELECT * FROM organization WHERE org_id='$SessionOrgId'") or die(mysqli_error($conn));
                                    $res = mysqli_fetch_object($qry);
                                ?>
                                <div class="author-box-job"><?= $res->organization_name?></div>
                            </div>
                            <div class="text-center">
                                <div class="author-box-description">
                                <!-- <p>
                                    Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur voluptatum alias molestias
                                    minus quod dignissimos.
                                </p> -->
                                </div>
                                <div class="mb-3 mt-2">
                                    <div class="text-small font-weight-bold">Follow On</div>
                                </div>
                                <a href="https://www.facebook.com/" target="_blank" class="btn btn-social-icon mr-1 btn-facebook">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="2em" viewBox="0 0 512 512">
                                        <path d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.31 482.38 504 379.78 504 256z"/>
                                    </svg>
                                </a>
                                <a href="https://twitter.com/" target="_blank" class="btn btn-social-icon mr-1 btn-twitter">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="2em" viewBox="0 0 512 512">
                                        <path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/>
                                    </svg>
                                </a>
                                <a href="https://www.instagram.com/" target="_blank" class="btn btn-social-icon mr-1 btn- instagram">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="2em" viewBox="0 0 448 512">
                                        <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/>
                                    </svg>
                                </a>
                                <a href="#" class="btn btn-social-icon mr-1 btn-globe">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="2em" viewBox="0 0 512 512">
                                        <path d="M352 256c0 22.2-1.2 43.6-3.3 64H163.3c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64H348.7c2.2 20.4 3.3 41.8 3.3 64zm28.8-64H503.9c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64H380.8c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32H376.7c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0H167.7c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26 20.9 58.2 27 94.7zm-209 0H18.6C48.6 85.9 112.2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192H131.2c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64H8.1C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM194.7 446.6c-11.6-26-20.9-58.2-27-94.6H344.3c-6.1 36.4-15.5 68.6-27 94.6c-10.5 23.6-22.2 40.7-33.5 51.5C272.6 508.8 263.3 512 256 512s-16.6-3.2-27.8-13.8c-11.3-10.8-23-27.9-33.5-51.5zM135.3 352c10 63.9 29.8 117.4 55.3 151.6C112.2 482.9 48.6 426.1 18.6 352H135.3zm358.1 0c-30 74.1-93.6 130.9-171.9 151.6c25.5-34.2 45.2-87.7 55.3-151.6H493.4z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4>Personal Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="">
                                <p class="clearfix">
                                <span class="float-left">
                                <i class="fas fa-phone"></i> Phone
                                </span>
                                <span class="float-right text-muted">
                                    <?= $ProfileData->contact?>
                                </span>
                                </p>
                                <p class="clearfix">
                                <span class="float-left">
                                    <i class="far fa-envelope"></i> Mail
                                </span>
                                <span class="float-right text-muted">
                                    <?= $ProfileData->email?>
                                </span>
                                </p>
                                <p class="clearfix">
                                <span class="float-left">
                                   <i class="fab fa-facebook-f"></i> Facebook
                                </span>
                                <span class="float-right text-muted">
                                    <!-- <a href="#">John Deo</a> -->
                                </span>
                                </p>
                                <p class="clearfix">
                                <span class="float-left">
                                   <i class="fab fa-twitter"></i> Twitter
                                </span>
                                <span class="float-right text-muted">
                                    <!-- <a href="#">@johndeo</a> -->
                                </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-8">
                    <div class="card">
                        <div class="padding-20">
                            <ul class="nav nav-tabs" id="myTab2" role="tablist">
                                <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="home-tab2" data-bs-toggle="tab" href="#about" role="tab" aria-selected="true">About</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                <a class="nav-link" id="profile-tab2" data-bs-toggle="tab" href="#settings" role="tab" aria-selected="false" tabindex="-1">Change Password</a>
                                </li>
                                 <li class="nav-item" role="presentation">
                                <a class="nav-link" id="profile-tab2" data-bs-toggle="tab" href="#signature" role="tab" aria-selected="false" tabindex="-1">Digital Signature</a>
                                </li>
                            </ul>
                            <div class="tab-content tab-bordered" id="myTab3Content">
                                <div class="tab-pane fade show active" id="about" role="tabpanel" aria-labelledby="home-tab2">
                                    <p class="m-t-30">Completed my graduation in Arts from the well known and
                                        renowned institution
                                        of India  SARDAR PATEL ARTS COLLEGE, BARODA in 2000-01, which was
                                        affiliated
                                        to M.S. University. I ranker in University exams from the same
                                        university
                                        from 1996-01.</p>
                                    <div class="section-title">Education</div>
                                    <ul>
                                        <li>B.A.,Gujarat University, Ahmedabad,India.</li>
                                        <li>M.A.,Gujarat University, Ahmedabad, India.</li>
                                        <li>P.H.D., Shaurashtra University, Rajkot</li>
                                    </ul>
                                    <div class="section-title">Experience</div>
                                    <ul>
                                        <li>One year experience as Jr. Professor from April-2009 to march-2010
                                        at B.
                                        J. Arts College, Ahmedabad.</li>
                                        <li>Three year experience as Jr. Professor at V.S. Arts &amp; Commerse
                                        Collage
                                        from April - 2008 to April - 2011.</li>
                                        <li>Lorem Ipsum is simply dummy text of the printing and typesetting
                                        industry.
                                        </li>
                                        <li>Lorem Ipsum is simply dummy text of the printing and typesetting
                                        industry.
                                        </li>
                                        <li>Lorem Ipsum is simply dummy text of the printing and typesetting
                                        industry.
                                        </li>
                                        <li>Lorem Ipsum is simply dummy text of the printing and typesetting
                                        industry.
                                        </li>
                                    </ul>
                                </div>
                                <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="profile-tab2">
                                    <div class="card-header" style="margin-left: 280px;">
                                        <h4>Change Password</h4>
                                    </div>
                
                                    <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="" style=" margin-left: 200px; margin-right: 200px;">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-lg-12 col-sm-12">
                                                    
                                                    <div class="form-group">
                                                        <label for="old_password"> Old Password <span class="text-danger">*</span> </label>
                                                        <input type="password" class="form-control" name="old_password" id="old_password" value="" required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="new_password"> New Password <span class="text-danger">*</span> </label>
                                                        <input type="password" class="form-control" name="new_password" id="new_password" value="" required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="confirm_password"> Confirm Password <span class="text-danger">*</span> </label>
                                                        <input type="password" class="form-control" name="confirm_password" id="confirm_password" value="" required>
                                                    </div>

                                                    <div class="card-footer text-center">
                                                        <button class="btn btn-primary" name="saveData" id="saveData" value="">Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                               <div class="tab-pane fade" id="signature" role="tabpanel" aria-labelledby="profile-tab2">
                                <div class="card-header" style="margin-left: 280px;">
                                    <h4>Digital Signature</h4>
                                </div>

                                <!-- Signature Form -->
                                <form method="POST" id="signatureForm" enctype="multipart/form-data">
                                   <div class="row mx-2">
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group mt-5">
                                            <label for="signature_file">Upload Digital Signature (Max: 30MB, Recommended: 300x100px)</label>
                                            <input type="file" class="form-control" name="signature_file" id="signature_file" accept=".jpg,.jpeg,.png,.gif" onchange="showPreview(this)" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 d-flex align-items-center justify-content-end mt-5">
                                        <div id="previewContainer">
                                            <img id="previewImage" style="max-width: 150px;" />
                                        </div>
                                    </div>
                                </div>
                                    <div class="form-group mt-3 mx-4">
                                        <button class="btn btn-primary" type="submit">Upload Signature</button>
                                    </div>
                                </form>

                              <!-- Signature Preview (initially hidden) -->
                                    <div class="text-center mt-4 d-flex justify-content-center signature-wrapper" style="<?php echo empty($ProfileData->signature_url) ? 'display:none;' : ''; ?>">
                                    <?php 
                                        $sig = $ProfileData->signature_url ?? '';
                                    ?>
                                    <div class="position-relative" style="display: inline-block;">
                                        <img 
                                            id="uploadedSignature" 
                                            src="<?php echo !empty($sig) ? 'signature/' . $sig . '?t=' . time() : ''; ?>" 
                                            alt="Signature" 
                                            style="max-width:300px; max-height:100px; display:<?php echo !empty($sig) ? 'block' : 'none'; ?>;"
                                        />
                                        <span 
                                            id="deleteSignatureIcon"
                                            onclick="deleteSignature()"
                                            title="Delete Signature"
                                            style="
                                                position: absolute;
                                                top: -10px;
                                                right: -10px;
                                                background: red;
                                                color: white;
                                                border-radius: 50%;
                                                padding: 4px 8px;
                                                cursor: pointer;
                                                font-weight: bold;
                                                font-size: 16px;
                                                box-shadow: 0 0 3px rgba(0,0,0,0.3);
                                                display: none;
                                            "
                                        >×</span>
                     </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once("ajax/footer.php") ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 

<script type="text/javascript">
      document.getElementById("image").onchange = function(){
          document.getElementById("form").submit();
      };

      $("document").ready(function(){

});

$("#FormId").submit(function() {
    var old_password = $("#old_password").val();
    var new_password = $("#new_password").val();
    var confirm_password = $("#confirm_password").val();

    if(old_password != "" && new_password != "" && confirm_password != "") {
        event.preventDefault();
        $.ajax({
            url: 'ajax/ChangePassword/ChangePassword.php',
            type: 'POST',
            data: {
                'old_password': old_password,
                'new_password': new_password,
                'confirm_password': confirm_password
            },
            success: function(data) {
                if(data == 1) {
                    swal('', 'Password changed Successfully', 'success').then((result) => {
                        window.location = "dashboard.php";
                    });
                } else if(data == 2) {
                    swal('Incorrect Password', 'Please enter correct password to change the existing password.', 'error');
                } else {
                    swal('','Error occured. Please try again', 'error')
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

});
document.getElementById("signatureForm").onsubmit = function (e) {
  e.preventDefault();

  const fileInput = document.getElementById("signature_file");
  const file = fileInput.files[0];
  if (!file) return;

  // Validate size
  if (file.size > 30 * 1024 * 1024) {
    Swal.fire("Error", "File size exceeds 30MB!", "error");
    return;
  }

  // Validate type
  const ext = file.name.split('.').pop().toLowerCase();
  if (!["jpg", "jpeg", "png", "gif"].includes(ext)) {
    Swal.fire("Invalid File", "Only jpg, jpeg, png, gif allowed!", "warning");
    return;
  }

  const formData = new FormData(this);

  fetch("ajax/profiles/signature.php", {
    method: "POST",
    body: formData,
  })
    .then(res => res.text())
    .then(response => {
      const trimmed = response.trim();

      if (/\.(jpg|jpeg|png|gif)$/i.test(trimmed)) {
        Swal.fire({
          icon: "success",
          title: "Uploaded!",
          text: "Signature saved successfully.",
          timer: 1500,
          showConfirmButton: false
        });

        const img = document.getElementById("uploadedSignature");
        img.src = "signature/" + trimmed + "?t=" + new Date().getTime(); // avoid cache
        img.style.display = "block";
        img.alt = "Signature";

        fileInput.value = ""; // clear input
      } else {
        Swal.fire("Error", response, "error");
      }
    })
    .catch(err => {
      console.error(err);
      Swal.fire("Error", "Upload failed. Try again.", "error");
    });
};
function deleteSignature() {
  Swal.fire({
    title: "Delete Signature?",
    text: "Are you sure you want to remove your signature?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Yes, delete it!",
    cancelButtonText: "Cancel"
  }).then((result) => {
    if (result.isConfirmed) {
      fetch("ajax/profiles/delete.php", { method: "POST" })
        .then((res) => res.text())
        .then((response) => {
          if (response.trim() === "success") {
            Swal.fire("Deleted!", "Your signature has been removed.", "success");

            const img = document.getElementById("uploadedSignature");
            const cross = document.getElementById("deleteSignatureIcon");
            const wrapper = document.querySelector(".signature-wrapper");

            if (img) img.style.display = "none";
            if (cross) cross.style.display = "none";
            if (wrapper) wrapper.style.display = "none";
          } else {
            Swal.fire("Error", response, "error");
          }
        })
        .catch((err) => {
          console.error(err);
          Swal.fire("Error", "Failed to delete signature.", "error");
        });
    }
  });
}
 function showPreview(input) {
    const file = input.files[0];
    const preview = document.getElementById('previewImage');

    if (file && (file.type === 'image/jpeg' || file.type === 'image/png')) {
      const reader = new FileReader();
      reader.onload = function (e) {
        preview.src = e.target.result;
         container.style.display = 'block';
      };
      reader.readAsDataURL(file);
    } else {
      // Reset to default image if invalid file
      preview.src = "default-signature.png"; // Replace with your placeholder image path
    }
  }









</script>


