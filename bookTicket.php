<?php
session_start();
include_once("include_files/config.php");

if(isset($_SESSION['client']['status'], $_SESSION['client']['id'], $_SESSION['client']['email']) && 
    $_SESSION['client']['status'] == true && $_SERVER["REQUEST_METHOD"] === "GET" ) {
   

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger text-center'>Invalid Ground Selection</div>";
    exit();
}

$g_id = intval($_GET['id']);
$qry = "SELECT * FROM grounds WHERE g_id = $g_id";
$result = mysqli_query($conn, $qry) or die("Ground fetch failed: " . mysqli_error($conn));
$ground = mysqli_fetch_assoc($result);

if (!$ground) {
    echo "<div class='alert alert-danger text-center'>Ground not found</div>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book <?php echo htmlspecialchars($ground['g_nm']); ?> | BOOKNPLAY</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
</head>
<body>

<section class="booking-section">
  <div class="row">
    <!-- Ground Details -->
    <div class="col-lg-5" style="flex:1 1 40%;">
      <div class="card">
        <img src="images/ground_img/<?php echo $ground['g_img']; ?>" 
             class="card-img-top" alt="<?php echo htmlspecialchars($ground['g_nm']); ?>">
        <div class="card-body">
          <h3 class="card-title"><?php echo htmlspecialchars($ground['g_nm']); ?></h3>
          <p class="text-muted mb-1">
            <i class="fas fa-map-marker-alt text-danger"></i> Rajkot
          </p>
          <h5 class="text-success fw-bold">₹<?php echo $ground['g_price']; ?>/hr</h5>
        </div>
      </div>
    </div>

    <!-- Booking Form -->
    <div class="col-lg-7" style="flex:1 1 55%;">
      <div class="booking-container">
        <div class="booking-header">
          <h2>Book <?php echo htmlspecialchars($ground['g_nm']); ?> via BOOKNPLAY</h2>
        </div>
       


        <form class="booking-form" action="include_files/book_process.php" method="post" id="bookingForm">
          <input type="hidden" name="ground_id" value="<?= $g_id ?>"> 

          <div class="form-group">
            <label for="name">User Name :- <?= $_SESSION['client']['unm'] ?></label>
            <input type="hidden" id="name" name="name" value="<?= $_SESSION['client']['unm'] ?>">
          </div>

          <div class="form-group">
            <label for="whatsapp">WhatsApp Number</label>
            <input type="tel" id="whatsapp" name="whatsapp" required pattern="[0-9]{10}" placeholder="Enter 10-digit number">
            <div class="error" id="whatsappError">Please enter a valid 10-digit WhatsApp number</div>
          </div>

          <div class="form-group">
            <label for="date">Select Date</label>
            <input type="date" id="date" name="date" required>
          </div>

          <div class="form-group">
            <label>Select Time Slot (2 hours each)</label>
            <div class="time-slots">
              <div class="time-slot">
                <input type="radio" id="morning1" name="time_slot" value="6_8" required>
                <label for="morning1">Morning (6AM - 8AM)</label>
              </div>
              <div class="time-slot">
                <input type="radio" id="morning2" name="time_slot" value="8_10">
                <label for="morning2">Morning (8AM - 10AM)</label>
              </div>
              <div class="time-slot">
                <input type="radio" id="night1" name="time_slot" value="18_20">
                <label for="night1">Evening (6PM - 8PM)</label>
              </div>
              <div class="time-slot">
                <input type="radio" id="night2" name="time_slot" value="20_22">
                <label for="night2">Night (8PM - 10PM)</label>
              </div>
            </div>
          </div>

          <button type="submit" class="btn-submit">Confirm Booking</button>
        </form>

        <div id="response"></div>
      </div>
    </div>
  </div>
</section>
 <style>
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: url('images/login.png') no-repeat center center/cover;
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px;
}

.booking-section {
  width: 100%;
  max-width: 1100px;
  background: rgba(0,0,0,0.8);
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.7);
  color: #fff;
  animation: fadeIn 1s ease-in-out;
}

.row {
  display: flex;
  flex-wrap: wrap;
  gap: 25px;
}

/* Ground Card */
.card {
  background: rgba(255,255,255,0.05);
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 5px 15px rgba(0,0,0,0.4);
}
.card-img-top {
  width: 100%;
  height: 280px;
  object-fit: cover;
}
.card-body {
  padding: 15px;
}

/* Booking Form */
.booking-header {
  background: linear-gradient(90deg, #00c6ff, #0072ff);
  padding: 15px;
  margin-bottom: 20px;
  text-align: center;
  border-radius: 8px;
}
.booking-header h2 { font-size: 22px; margin: 0; color:#fff; }

input, select {
  width:100%;
  padding:12px;
  border:1px solid rgba(0,198,255,0.6);
  border-radius:8px;
  background:rgba(0,0,0,0.45);
  color:#fff;
  font-size:15px;
  backdrop-filter: blur(4px);
  transition:all 0.3s ease;
}
input::placeholder, select {
  color:rgba(255,255,255,0.7);
}
input:focus, select:focus {
  border-color:#00c6ff;
  box-shadow:0 0 10px rgba(0,198,255,0.6);
  background:rgba(0,0,0,0.6);
}
.form-group { margin-bottom: 15px; }

/* Time Slots */
.time-slots { display:flex; flex-wrap:wrap; gap:12px; }
.time-slot { flex:1 1 45%; }
.time-slot input { display:none; }
.time-slot label {
  display:block;
  padding:12px;
  border:1px solid rgba(0,198,255,0.4);
  border-radius:8px;
  text-align:center;
  cursor:pointer;
  background:rgba(0,0,0,0.4);
  color:#fff;
  font-size:15px;
  transition:.3s;
  backdrop-filter: blur(3px);
}
.time-slot label:hover {
  background:rgba(0,0,0,0.55);
  border-color:#00c6ff;
}
.time-slot input:checked+label {
  background:linear-gradient(90deg, #00c6ff, #0072ff);
  color:#fff;
  font-weight:600;
  border:none;
  box-shadow:0 0 10px rgba(0,198,255,0.6);
}

/* Buttons */
.btn-submit {
  width:100%;
  padding:14px;
  margin-top:15px;
  background:linear-gradient(90deg,#00c6ff,#0072ff);
  border:none;
  border-radius:8px;
  color:#fff;
  font-weight:600;
  transition:.3s;
}
.btn-submit:hover {
  transform:translateY(-2px);
  box-shadow:0 4px 12px #0072ff;
}

.error {
  color:#ff4d4d;
  font-size:14px;
  display:none;
  margin-top:5px;
}

/* Date picker */
input[type="date"]::-webkit-calendar-picker-indicator {
  filter: invert(1);
  cursor: pointer;
  opacity: 0.8;
}

/* Slot colors */
.booked-slot label {
  background: red !important;
  color: white !important;
  cursor: not-allowed;
  opacity: 0.8;
}
.past-slot label {
  background: gray !important;
  color: white !important;
  opacity: 0.6;
  cursor: not-allowed;
}

@keyframes fadeIn {
  from{opacity:0; transform:translateY(-20px);}
  to{opacity:1; transform:translateY(0);}
}
  </style>

<script>
document.getElementById("bookingForm").addEventListener("submit", function(e){
  e.preventDefault();

  let form = this;
  let formData = new FormData(form);

  fetch(this.action, { method: "POST", body: formData })
  .then(res => res.text())
  .then(data => {
    document.getElementById("response").innerHTML = data;
    if (data.toLowerCase().includes("success") || data.toLowerCase().includes("booked")) {
      form.reset();
    }
  })
  .catch(err => {
    document.getElementById("response").innerHTML = "<div class='alert alert-danger'>⚠ Something went wrong. Please try again.</div>";
  });
});
</script>

<script>
// Fetch booked and disable past slots
document.getElementById("date").addEventListener("change", function(){
  let selectedDate = this.value;
  let groundId = document.querySelector("input[name='ground_id']").value;

  if(!selectedDate) return;

  fetch("get_booked_slots.php?ground_id=" + groundId + "&date=" + selectedDate)
  .then(res => res.json())
  .then(bookedSlots => {
    // Reset all slots
    document.querySelectorAll(".time-slot").forEach(slot => {
      slot.classList.remove("booked-slot", "past-slot");
      let input = slot.querySelector("input");
      input.disabled = false;
    });

    // Disable booked slots (red)
    bookedSlots.forEach(slotVal => {
      let input = document.querySelector(`input[value="${slotVal}"]`);
      if(input){
        input.disabled = true;
        input.checked = false;
        input.parentElement.classList.add("booked-slot");
      }
    });

    // Disable past slots if today (gray)
    let today = new Date();
    let selected = new Date(selectedDate);
    if (selected.toDateString() === today.toDateString()) {
      let currentHour = today.getHours();

      document.querySelectorAll(".time-slot input").forEach(input => {
        let [start, end] = input.value.split("_").map(Number);
        if (currentHour >= end) {
          input.disabled = true;
          input.parentElement.classList.add("past-slot");
        }
      });
    }
  })
  .catch(err => console.error(err));
});
</script>

<script>
// Date limit (today to +5 days)
let today = new Date();
let dd = String(today.getDate()).padStart(2, '0');
let mm = String(today.getMonth() + 1).padStart(2, '0');
let yyyy = today.getFullYear();
let todayStr = yyyy + '-' + mm + '-' + dd;

let maxDate = new Date();
maxDate.setDate(maxDate.getDate() + 5);
let ddMax = String(maxDate.getDate()).padStart(2, '0');
let mmMax = String(maxDate.getMonth() + 1).padStart(2, '0');
let yyyyMax = maxDate.getFullYear();
let maxStr = yyyyMax + '-' + mmMax + '-' + ddMax;

document.getElementById("date").setAttribute("min", todayStr);
document.getElementById("date").setAttribute("max", maxStr);
</script>

</body>
</html>
<?php }else{
  header('location:login.php');
  exit();
} ?>
