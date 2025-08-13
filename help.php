<?php
require_once("ajax/header.php");

?>


<style>
    

  html, body {
  background: #efefef;      
  height:100%;  
}
#center-text {          
  display: flex;
  flex: 1;
  flex-direction:column; 
  justify-content: center;
  align-items: center;  
  height:100%;
  
}
#chat-circle {
  position: fixed;
  bottom: 50px;
  right: 50px;
  background: #5A5EB9;
  width: 80px;
  height: 80px;  
  border-radius: 50%;
  color: white;
  padding: 28px;
  cursor: pointer;
  box-shadow: 0px 3px 16px 0px rgba(0, 0, 0, 0.6), 0 3px 1px -2px rgba(0, 0, 0, 0.2), 0 1px 5px 0 rgba(0, 0, 0, 0.12);
}

.btn#my-btn {
     background: white;
    padding-top: 13px;
    padding-bottom: 12px;
    border-radius: 45px;
    padding-right: 40px;
    padding-left: 40px;
    color: #5865C3;
}
#chat-overlay {
    background: rgba(255,255,255,0.1);
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    display: none;
}


.chat-box {
  display:none;
  background: #efefef;
  position:fixed;
  right:30px;
  bottom:50px;  
  width:350px;
  max-width: 85vw;
  max-height:100vh;
  border-radius:5px;  
/*   box-shadow: 0px 5px 35px 9px #464a92; */
  box-shadow: 0px 5px 35px 9px #ccc;
}
.chat-box-toggle {
  float:right;
  margin-right:15px;
  cursor:pointer;
}
.chat-box-header {
  background: #5A5EB9;
  height:70px;
  border-top-left-radius:5px;
  border-top-right-radius:5px; 
  color:white;
  text-align:center;
  font-size:20px;
  padding-top:17px;
}
.chat-box-body {
  position: relative;  
  height:370px;  
  height:auto;
  border:1px solid #ccc;  
  overflow: hidden;
}

  .main-sidebar .sidebar-menu li a {
      position: relative;
      display: flex;
      align-items: center;
      height: 50px;
      padding: 0 20px;
      width: 100%;
      letter-spacing: .3px;
      color: #60686f;
      font-weight: 500 !important;
      text-decoration: none;
  }

    </style>

<link rel="stylesheet" href="bot_css/bot.css">
<!-- Main Content -->
<div class="main-content">
    <section class="section">
    <ul class="breadcrumb breadcrumb-style ">
        <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Help & Support</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            <!-- <li class="breadcrumb-item active">Healp & Support</li> -->
        </ul>  
        
        <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">
                    
                </div>
            </li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Terms  And Conditions</h4>
                </div>

                <form method="POST" id="FormId" action="" >
                    <input type="hidden" name="menu_id" id="menu_id" value="" >
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-lg-12 col-sm-12">
                                <div class="form-group">
                                    <h6>TERMS OF USE</h6>
                                </div>
                                At the center of every digital healthcare service is a software system. For India to become a global leader in healthcare, there must be access to high quality cost-effective software systems.
                                This is where Health360 comes into play – building a platform to democratize access to digital healthcare, especially in the remote parts of the country. We are here to empower the force at the core of the healthcare system in India – The Doctors.
                            </div>
                            
                            <div class="form-group col-lg-12 col-sm-12">
                                <div class="form-group">
                                    <h6>CONDITIONS OF USE</h6>
                                </div>
                                You must be 18 years of age or older to register, use the Services, or visit or use the Website in any manner. By registering, visiting and using the Website or accepting this Agreement, you represent and warrant to Fortis that you are 18 years of age or older, and that you have the right, authority and capacity to use the Website and the Services available through the Website, and agree to and abide by this Agreement.
                            </div>
                            
                            <div class="form-group col-lg-12 col-sm-12">
                                <div class="form-group">
                                    <h6>END-USER ACCOUNT AND DATA PRIVACY</h6>
                                </div>
                                    The terms “personal information” and “sensitive personal data or information” are defined under the SPI Rules, and are reproduced in the Privacy Policy.
                                    Fortis and its Partners may by the Services, collect information relating to the devices through which you access the Website, location from which you access and anonymous data of your usage. The collected information will be used only for improving the quality of the Services and to build new services.
                                    The Website and App allows Fortis and its Partners to have access to Users’ personal email or phone number, for the purpose of communication and analytics.
                            </div>
                            
                            <div class="form-group col-lg-4 col-sm-12">
                                <a href="https://healthplix.com/contact-us/" title="Image from freeiconspng.com">
                                    <img src="https://www.freeiconspng.com/uploads/contact-phone-icon-4.png" width="30" alt="Contact Phone Icon" />
                                </a>
                                    ....
                                    <h4>Contact</h4>
                                    <!-- <p>Dhalbhum Road, Sakchi , Jamshedpur, Jharkhand - 831001 </p>
                                    <p>Helpline</p>
                                    <p>080 6750 6860</p>
                                    <a href="">8527676690</a>                          
                                    <p>contactus.escorts@healthcare.com</p> -->
                            </div>

                            <!-- <div class="form-group col-lg-4 col-sm-12">
                                <a href="https://mail.google.com/mail/u/0/#inbox?compose=new" title="Image from freeiconspng.com">
                                    <img src="https://www.freeiconspng.com/uploads/email-icon-by-ovilia1024-on-deviantart-16.png" width="30" alt="Email icon by Ovilia1024 on DeviantArt" />
                                </a>
                                    ....
                                    <h4>Email</h4>
                            </div> -->
                                                        
                            <div class="form-group col-lg-4 col-sm-12">
                                <a href="https://mail.google.com/mail/u/0/#inbox?compose=new" title="Image from freeiconspng.com">
                                    <img src="https://www.freeiconspng.com/uploads/email-icon-by-ovilia1024-on-deviantart-16.png" width="30" alt="Email icon by Ovilia1024 on DeviantArt" />
                                </a>
                                    ....
                                    <h4>Email</h4>
                                    <!-- xur Information hemanth@13146gmail.com</p> -->

                                    <div class="">
                                    
                                    <!-- <button onclick="hideShow()"><img src="https://www.freeiconspng.com/uploads/live-chat-icon-20.png" width="40" alt="Icon Download Live Chat"/></button>
                                        </a>
                                     ....
                                    <h4>chat</h4> -->
                            </div>
                            </div>                 
                            
                            <div id="center-text">
                                <!-- <h2>ChatBox UI</h2>
                                <p>Message send and scroll to bottom enabled </p> -->
                              </div> 
                            <div id="body"> 
  
                          <div id="chat-circle" class="btn btn-raised">
                                  <div id="chat-overlay"></div>
                                  <i class="material-icons">speaker_phone</i>
                            </div>
                    
                                  <div class="chat-box">
                                    <div class="chat-box-header">
                                      ChatBot
                                      <span class="chat-box-toggle"><i class="material-icons">close</i></span>
                                    </div>
                                    <div class="chat-box-body">
                                      <!-- <div class="chat-box-overlay">   
                                      </div>
                                      <div class="chat-logs">
                                      
                                      </div>chat-log -->
                                      <div id="container">
                                        <div id="dot1"></div>
                                        <div id="dot2"></div>
                                        <div id="screen" >
                                            <div id="header">ONLINE CHATBOT</div>
                                            <div id="messageDisplaySection">
                                                <div id="messagesContainer">
                                                <!-- <div class="chat usersMessages">I need your help to build a website.</div> -->
                                            </div>
                                        </div>
                                            <!-- messages input field -->
                                            <div id="userInput">
                                                <input type="text" name="messages" id="messages" autocomplete="OFF" placeholder="Type Your Message Here." required>
                                                <input type="submit" value="Send" id="send" name="send">
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                  </div>
                  </div>
                            <div class="form-group col-lg-12 col-sm-12">
                                <label for="web_icon"> Feedback </label>
                                <textarea type="text" class="form-control web_icon" name="web_icon" id="web_icon" value="" ></textarea>
                            </div>

                        </div>
                    </div>

                    <div class="card-footer text-center">
                        <button class="btn btn-primary" name="saveData" id="saveData" value="" onclick="feedback()">Submit</button>
                    </div>
                </form>
            </div>
        </div>

        <form action="" method="POST" id="deleteFormId">
            <input type="hidden" name="deleteID" id="deleteID" value="" />
        </form>

    </section>

</div>


    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    
    <!-- Jquery Start -->
    <script>
        
        $(document).ready(function(){
            $("#messages").on("keyup",function(){

                if($("#messages").val()){
                    $("#send").css("display","block");
                }else{
                    $("#send").css("display","none");
                }
            });
        });

function feedback(){
  var feedback = $("#web_icon").val();

  // alert(feedback);
  $.ajax({
        url:"ajax/help/insertfeedback.php",
        type:"post",
        data:{
          feedback:feedback
        },
        success: function(data){
             console.log(data);
              if(data == 1) {
                        swal('', 'Feedback Submited', 'success');
                        $('#web_icon').val('');
                    } else  if(data == 2) {
                        swal('', 'Feedback Required', 'warning');
                        $('#web_icon').val('');
                    } else {
                        swal('','Error occured. Please try again', 'error')
                    }
                },  
                error: function(err)  {
                    console.log(err);
        }
  });
}


        $("#send").on("click",function(e){
            $userMessage = $("#messages").val();
            $appendUserMessage = '<div class="chat usersMessages">'+ $userMessage +'</div>';
            $("#messageDisplaySection").append($appendUserMessage);

            // ajax start
            $.ajax({
                url: "bot_css/bot.php",
                type: "POST",
                data: {messageValue: $userMessage},
                success: function(data){
                    // show response
                    $appendBotResponse = '<div id="messagesContainer"><div class="chat botMessages">'+data+'</div></div>';
                    $("#messageDisplaySection").append($appendBotResponse);
                }
            });
            $("#messages").val("");
            $("#send").css("display","none");
        });
  
 

  
  $(document).delegate(".chat-btn", "click", function() {
    var value = $(this).attr("chat-value");
    var name = $(this).html();
    $("#chat-input").attr("disabled", false);
    generate_message(name, 'self');
  })
  
  $("#chat-circle").click(function() {    
    $("#chat-circle").toggle('scale');
    $(".chat-box").toggle('scale');
  })
  
  $(".chat-box-toggle").click(function() {
    $("#chat-circle").toggle('scale');
    $(".chat-box").toggle('scale');
  })
  

     
    </script>

    

<?php require_once("ajax/footer.php") ?>




