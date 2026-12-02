<?php
require 'config.php';

if (empty($_SESSION['logged_in'])) {
    header('Location: index.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UBAF Dummies Agency Center</title>
    <link rel="icon" href="./img/UBAF.png" type="image/png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css" integrity="sha512-t7Few9xlddEmgd3oKZQahkNI4dS6l80+eGEzFQiqtyVYdvcSG2D3Iub77R20BdotfRPA9caaRkg1tyaJiPmO0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body>
    <nav class="navbar topbar px-4 sticky-top">
        <div class="d-flex gap-2">
            <img src="./img/UBAF.png" alt="" class="nav-avatar">
            <span class="navbar-brand text-white fw-bold">
                <span class="brand-light">UBAF</span> Dummies Agency Center
            </span>
        </div>
        <div class="d-flex gap-5 align-items-center">
            <button type="button" id="rainbow-btn" class="btn btn-sm btn-outline-light rainbow-off" onclick="rainbowMode()" title="Toggle rainbow mode"><i class="bi bi-palette"></i></button>
            <div class="nav-profile">
                <img src="./img/<?php echo htmlspecialchars($_SESSION['username']); ?>.jpg" alt="" class="nav-avatar">
                <div>
                    <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <small><a href="logout.php">Logout</a></small>
                </div>
            </div>
            <div class="nav-profile">
                <div>
                    <span>Ibvabo AK47</span>
                    <small>Operator</small>
                </div>
                <img src="./img/Hauzan.jpg" alt="HA" class="nav-avatar">
            </div>
        </div>
    </nav>
    
    <div class="row text-white wrapper">
        
        <aside class="sidebar col-lg-2 p-4">
            <h4 class="menu-label">Menu</h4>
            <a href="home.php" class="menu-link nav-btn"><i class="bi bi-house-door"></i> Home</a>
            <a href="#" class="menu-link active nav-btn"><i class="bi bi-search"></i> About</a>
            <a href="badge.php" class="menu-link nav-btn"><i class="bi bi-trophy"></i> Badges</a>
            <div class="accordion accordion-flush" id="accordionExample">
                <div class="accordion-item nav-accordion">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button nav-accordion accordion-btn text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNav" aria-expanded="true" aria-controls="collapseNav">
                            <i class="bi bi-people nav-btn"></i> Members
                        </button>
                    </h2>
                    <div id="collapseNav" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body nav-accordion d-flex flex-column">
                            <h5>X RPL A</h5>
                            <a href="hauzan.php" class="menu-link nav-btn"><i class="bi bi-person"></i> Hauzan <span class="badge badge-ope">Operator</span></a>
                            <a href="sajid.php" class="menu-link nav-btn"><i class="bi bi-person"></i> Sajid <span class="badge badge-big">Biggest One</span></a>
                            <h5 class="mt-3">X RPL B</h5>
                            <a href="arka.php" class="menu-link nav-btn"><i class="bi bi-person"></i> Arka <span class="badge badge-gla">Glass</span></a>
                            <a href="fathan.php" class="menu-link nav-btn"><i class="bi bi-person"></i> Fathan <span class="badge badge-str">Street Fight</span></a>
                            <a href="ihsan.php" class="menu-link nav-btn"><i class="bi bi-person"></i> Ihsan <span class="badge badge-ill">Illustrator</span></a>
                            <a href="mikhail.php" class="menu-link nav-btn"><i class="bi bi-person"></i> Mikhail <span class="badge badge-ceo">CEO</span></a>
                            <h5 class="mt-3">X RPL C</h5>
                            <a href="adib.php" class="menu-link nav-btn"><i class="bi bi-person"></i> Adib <span class="badge badge-sma">Smartest Stupid</span></a>
                            <a href="nadhif.php" class="menu-link nav-btn"><i class="bi bi-person"></i> Nadhif <span class="badge badge-ai">AI Engineer</span></a>
                            <a href="raffi.php" class="menu-link nav-btn"><i class="bi bi-person"></i> Raffi <span class="badge badge-bla">Black Silence</span></a>
                            <a href="members.php" class="menu-link nav-btn"><i class="bi bi-three-dots"></i> More</a>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
        
        <main class="col-lg-10 mt-3">
            <div class="card p-4">
                <div class="card in-card d-flex flex-row justify-content-between gap-5">
                    <div>
                        <h1>About us</h1>
                        <p>UBAF Dummies Agency Center is a club that was made by two clubs with the same objective. Remove boredom entirely. The two clubs now will work together to have some fun. There are tons of things that had happened to our website and there are tons more in the future.
                        </p>
                    </div>
                    <img src="./img/UBAF.png" alt="" width="150px" height="150px" class="rounded-2">
                </div>
                <h2 class="mt-3">Our Activities</h2>
                <div class="mt-3 d-flex justify-content-between">
                    <div class="card in-card activity-card">
                        <h3>Game On Often Night <span class="badge badge-goon">GOON</span></h3>
                        <p>Happens anytime mainly at night and and has many correlation with the rest of the activity.</p>
                    </div>
                    <div class="card in-card activity-card">
                        <h3>Dinner In Cold Kitchen <span class="badge badge-dick">DICK</span></h3>
                        <p>This usually happens at night and it is usually done before we GOON while we DAMN.</p>
                    </div>
                    <div class="card in-card activity-card">
                        <h3>Discussion At Many Nooks <span class="badge badge-damn">DAMN</span></h3>
                        <p>The most common activity out of all, done in the gazebo, mosque or anywhere else.</p>
                    </div>
                    <div class="card in-card activity-card">
                        <h3>Creation Under No Tension <span class="badge badge-cunt">CUNT</span></h3>
                        <p>Create anything your heart desires and it is even better you made it for GOON.</p>
                    </div>
                </div>
                <h2 class="mt-3">History of UBAF</h2>
                <div class="mt-3 d-flex justify-content-between">
                    <div class="card in-card history-card">
                        <h3>The creation of UBAF</h3>
                        <h4>(September 20 2026)</h4>
                        <p>UBAF was a creation made by Mikail Aqeela Hassan, an unemployed, bored as f#$k, and looking for entertainment. A musyrif said to the students in dorm about where Syaamil is. Nobody knows, but Mikail was bored and decided to find Syaamil himself. That has inspired Mikail to create "Unemployed Bored As F#$k" also known as UBAF for those who are bored and has nothing else to do.</p>
                    </div>
                    <div class="card in-card history-card">
                        <h3>The creation Of ASS</h3>
                        <h4>(September 22 2026)</h4>
                        <p>ASS was a creation made by Hauzan Al-Khawarizmi, a bored student, wanting to create something. One time, Hauzan was in a gazebo with his friends. Since they we're also bored,Hauzan had a plan to create a club for them. Hauzan didn't know what to name but fathan once mentioned about one of his other friend being autistic, that gave Hauzan the inspiration to start naming the club "Autism Spectrum Specialist" also know as ASS.</p>
                    </div>
                    <div class="card in-card history-card">
                        <h3>The Combined Power</h3>
                        <h4>(September 24 2026)</h4>
                        <p>After Hauzan created his group. Mikail told Hauzan that he has his own group. This gave both of us the idea to combine them and create the anti-boredom group named "ASS X UBAF". This group will try to keep growing and we join those who are worthy and must fit the requirements. It keeps growing till disaster strucks</p>
                    </div>
                </div>
                <div class="mt-3 d-flex justify-content-between">
                    <div class="card in-card history-card">
                        <h3>The Group Leak</h3>
                        <h4>(October 8 2026)</h4>
                        <p>One of our Members took a look of our whatsapp group but then there was student named "Anga" that looked at our group and has spread the info to everyone, causing the entire friend group leaked. this caused a major disaster and made everyone want to join the group. This alone could potentially tear our entire group. So Mikail and Hauzan tried to think of a valid solution to fix this problem.</p>
                    </div>
                    <div class="card in-card history-card">
                        <h3>The Reconfiguration</h3>
                        <h4>(October 10 2026)</h4>
                        <p>Because of this leak. We new that the core source of why it is famous is the name that Hauzan came up for his group. So we changed its meaning to "Autisticly Stupid Specialist". This change should slow down the disaster. Although, there are still more that needs fixing and the shorten for the group is now the main reason and it doesn't seem like we have a choice.</p>
                    </div>
                    <div class="card in-card history-card">
                        <h3>The Full Fusion</h3>
                        <h4>(October 24 2026)</h4>
                        <p>We had no other choice. We remove the core source of why it is famous very quickly. The name that Hauzan came up for his group is the main cause. We removed the name. It still existed in our group, just hidden for everyone to see. We renamed our group from "ASS X UBAF" to "UBAF Dummies Agency Center". Fully combining the group to the point that UBAF is completely upgraded and ASS has fully turned into a nuclear experiment.</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

</body>
</html>