<?php require_once("ajax/header.php"); ?>

<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  html, body {
    width: 100vw !important;
    height: 100vh !important;
    overflow: hidden !important;
    font-family: Arial, sans-serif;
    background: #f5f6fa;
  }
  ::-webkit-scrollbar { width: 0; height: 0; }

  #tv-display {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    display: flex;
    flex-direction: column;
    background: #f5f6fa;
    z-index: 1000;
  }

  /* TOP 60% */
  .top {
    flex: 6;
    display: flex;
    width: 100%;
  }

  /* LEFT with bigger circular avatar */
  .left {
    width: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
  }
  .left.hidden {
    display: none !important;
  }
  .left .avatar {
    width: 340px;
    height: 340px;
    border-radius: 50%;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }
  .left .avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .name-label {
    margin-top: 16px;
    font-size: 2rem;
    font-weight: 800;
    color: #2f3640;
    background: rgba(255,255,255,0.9);
    padding: 8px 16px;
    border-radius: 4px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }

  /* RIGHT centered content */
  .right {
    width: 50%;
    padding: 20px;
    display: flex;  
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    overflow-y: auto;
    transition: all 0.3s ease;
  }
  .right.full {
    width: 80% !important;
    margin: 0 auto;
  }

  .patient-card {
    width: 100%;
    max-width: 600px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    padding: 20px;
    text-align: center;
  }
  .patient-card h2 {
    margin-bottom: 12px;
    font-size: 1.5rem;
    color: #333;
    border-bottom: 2px solid #eee;
    padding-bottom: 8px;
  }

  /* BOTTOM 40% */
  .bottom {
    flex: 4;
    border-top: 1px solid #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    padding: 10px;
  }
  .bottom img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
  }
  .cardBody{
    background: #2f3640;
  }

  @media (max-width: 1024px) {
    .top { flex-direction: column; }
    .left, .right { width: 100%; height: 50%; }
    .right.full { width: 100%; margin: 0; }
  }
</style>

<div id="tv-display">
  <!-- TOP 60% -->
  <div class="top">
    <div class="left">
      <div class="avatar">
        <img src="organisation_images/1.jpg" alt="Doctor">
      </div>
      <div class="name-label">Dr. Placeholder</div>
    </div>
    <div class="right">
      <div class="patient-card ">
        <h2>Active Patients</h2>
        <div id="showMenusData1"></div>
      </div>
      <div class="patient-card">
        <h2>Next Patient</h2>
        <div id="showMenusData"></div>
      </div>
    </div>
  </div>

  <!-- BOTTOM 40% -->
  <div class="bottom">
    <img src="ad-placeholder.jpg" alt="Advertisement">
  </div>
</div>

<?php require_once("ajax/footer.php"); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  let previousVisitorsActive = '';
  let previousVisitorsDisplay = null;

  $(function(){
    GetVisitorsActive();
    GetVisitorsDisplay();

    setInterval(() => {
      GetVisitorsActive();
      GetVisitorsDisplay();
    }, 5000);
  });

  function GetVisitorsActive() {
    $.ajax({
      url: 'ajax/AppointmentBooking/VisitorsActivePatient.php',
      type: 'GET',
      success: function(data) {
        if (data !== previousVisitorsActive) {
          previousVisitorsActive = data;
          $('#showMenusData1').html(data || '');
        }
      },
      error: console.error
    });
  }

  function GetVisitorsDisplay() {
    $.ajax({
      url: 'ajax/AppointmentBooking/GetVisitorNextPatient.php',
      type: 'GET',
      dataType: 'json',
      success: function(data) {
        const isDifferent = JSON.stringify(data) !== JSON.stringify(previousVisitorsDisplay);

        if (isDifferent) {
          previousVisitorsDisplay = data;

          if (data) {
            $('.left').removeClass('hidden');
            $('.right').removeClass('full');
            $('.left .avatar img').attr('src', 'doctor_images/' + data.doctor_img);
            $('.name-label').text('Dr. ' + data.doctor_full_name);
            $('#showMenusData').html(`
              <p><b>${data.appoint_unicode}</b></p>
              <p><b>${data.patient_name}</b></p>
              <p>NEXT</p>
            `);
          } else {
            $('.left').addClass('hidden');
            $('.right').addClass('full');
            $('#showMenusData').empty();
          }
        }
      },
      error: console.error
    });
  }
</script>

