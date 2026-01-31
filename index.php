<?php
// priest_announcement.php
// You can fetch details from a database, but here we'll use variables for simplicity
$priest_name = "Rev.Stephen Ewatu";
$date_of_birth = "1980-04-01";
$date_of_death = "2026-01-29";
$message = "With deep sorrow, we announce the passing of our beloved priest, Rev.  Stephen Ewatu. 
He faithfully served the diocese with humility and devotion. 
May his soul rest in eternal peace.

**THE FINAL BURIAL PROGRAM FOR REV STEPHEN EWATU **
The final burial details are as follows:

On Saturday 31st January 2026, the body will be picked from Bethesda hospital and taken to Alere Parish in Amuria Archdeaconry for a funeral service at 10:00 a.m. This is the station where he worked before his transfer to Ojetenyang 

In the afternoon of Saturday 31st, the body will proceed from Alere to Obulai parish centre church where he served for eight years for a funeral service at 2:00 p.m. 

Then the body will be brought to St. Mark’s church Serere, the archdeaconry headquarters for a service at 4:00 p.m . 

After the service in St. Mark, the body goes to Ojetenyang parish where he has been serving for a night vigil. 

On Sunday 1st February 2026. There will be a service in Ojetenyang parish centre church starting at 10:00 a.m. Thereafter the body leaves for his ancestral home in Angole village, Olupe parish, Kyere sub county, Serere district.

The late will then be laid to rest on Monday 2nd February 2026 in Angole village, Olupe parish, kyere sub county, Serere district . The service will start at exactly mid-day.

our deepest condolences to the widow, the children, the extended family and clan of the late Rev Stephen Ewatu. May God grant you all comfort and peace during this trying time. 

 NB: THERE WILL BE MEETINGS AT ST PETER’S CATHEDRAL SOROTI COMPOUND FROM FRIDAY 30TH JANUARY TO SUNDAY 1ST FEBRUARY 2026 AT 4:00 P.M DAILY. 

✝️ Rest in peace servant of the most high God.

";

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Death Announcement - Diocese</title>
  <style>
    body {
      font-family: "Georgia", serif;
      background:#b38bbb;
      color: #333;
      margin: 0;
      padding: 0;
    }
    .announcement {
      max-width: 700px;
      margin: 50px auto;
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
    }
    .announcement img {
      width: 250px;
      height: 250px;
      border-radius: 50%;
      margin-bottom: 20px;
    }
    h1 {
      color: #8f00ad;
      margin-bottom: 10px;
    }
    .dates {
      font-style: italic;

      margin-bottom: 20px;
    }
    .message {
      line-height: 1.6;
      margin-bottom: 30px;
    }
    .footer {
      font-size: 0.9em;
      color: #555;
    }
  </style>
</head>
<body>
  <div class="announcement">
    <img src="image/priest.jpeg" alt="Priest Photo">
    <h1><?php echo $priest_name; ?></h1>
    <div class="dates">
      Born: <?php echo $date_of_birth; ?> — Called to Eternal Rest: <?php echo $date_of_death; ?>
    </div>
    <div class="message">
      <?php echo nl2br($message); ?>
       <a href="../index.html" style="display:inline-block; padding:10px 20px; background:#b38bbb; color:#fff; text-decoration:none; border-radius:5px;">
  RETURN TO HOME PAGE
</a>
    </div>
    <div class="footer">
      Diocese of Soroti — “Blessed are those who die in the Lord” (Rev 14:13)
    </div>
  </div>

  <script>
    // Simple script to show a candle emoji flicker effect
    document.addEventListener("DOMContentLoaded", function() {
      const footer = document.querySelector(".footer");
      setInterval(() => {
        footer.innerHTML = "🕯️ Diocese of Soroti — “Blessed are those who die in the Lord” (Rev 14:13)";
        setTimeout(() => {
          footer.innerHTML = "Diocese of Soroti — “Blessed are those who die in the Lord” (Rev 14:13)";
        }, 800);
      }, 1600);
    });
  </script>
 

</body>
</html>
