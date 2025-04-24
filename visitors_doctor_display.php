<?php require_once("ajax/header.php"); ?>

<style>
  /* ========= Reset all margins/padding & force full-screen ========= */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
  html, body {
    width: 100vw !important;
    height: 100vh !important;
    overflow: hidden !important;
  }
  /* Hide any stray scrollbars */
  ::-webkit-scrollbar { width: 0; height: 0; }

  /* ========= Our TV wrapper ========= */
  #tv-display {
    position: fixed;
    top: 0; left: 0;
    width: 100vw !important;
    height: 100vh !important;
    z-index: 1000;
    background: #f5f6fa;
  }

  /* 60% for main content */
  #tv-display .top {
    height: 60vh;
    display: flex;
    width: 100%;
  }

  /* 40% for ads */
  #tv-display .bottom {
    height: 40vh;
    width: 100%;
    border-top: 1px solid #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
  }

  /* ===== Doctor side (left 50%) ===== */
  #tv-display .top .left {
    width: 50%;
    position: relative;
    background: url('your-image.jpg') center/cover no-repeat;
  }
  /* Dark overlay so text is legible */
  #tv-display .top .left::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.25);
  }
  /* Name badge */
  #tv-display .top .left .name-label {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1;
    background: rgba(255,255,255,0.9);
    padding: 8px 16px;
    border-radius: 4px;
    font-size: 1.2rem;
    font-weight: 600;
    color: #2f3640;
  }

  /* ===== Patient side (right 50%) ===== */
  #tv-display .top .right {
    width: 50%;
    padding: 20px;
    overflow-y: auto;
    background: #fdfdfd;
  }
  #tv-display .top .right .patient-card {
    background: #fff;
    border-radius: 6px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 16px;
    padding: 16px;
  }
  #tv-display .top .right .patient-card h2 {
    margin-bottom: 8px;
    font-size: 1.4rem;
    color: #222;
    border-bottom: 1px solid #eee;
    padding-bottom: 4px;
  }

  /* ===== Ads image ===== */
  #tv-display .bottom img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
  }

  /* ===== Small-screen fallback ===== */
  @media (max-width: 1024px) {
    #tv-display .top { flex-direction: column; height: 60vh; }
    #tv-display .top .left,
    #tv-display .top .right { width: 100%; height: 50%; }
    #tv-display .bottom { height: 40vh; }
  }
</style>

<div id="tv-display">
  <!-- TOP 60% -->
  <div class="top">
    <div class="left">
      <div class="name-label">Dr. John Doe</div>
    </div>
    <div class="right">
      <div class="patient-card">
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

<script>
  $(function(){
    GetVisitorsActive();
    GetVisitorsDisplay();
  });

  function GetVisitorsActive() {
    $.ajax({
      url: 'ajax/AppointmentBooking/VisitorsActivePatient.php',
      type: 'GET',
      success: data => $('#showMenusData1').html(data || ''),
      error: console.error
    });
  }

  function GetVisitorsDisplay() {
    $.ajax({
      url: 'ajax/AppointmentBooking/GetVisitorNextPatient.php',
      type: 'GET',
      success: data => $('#showMenusData').html(data || ''),
      error: console.error
    });
  }
</script>
