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
            <a href="about.php" class="menu-link nav-btn"><i class="bi bi-search"></i> About</a>
            <a href="#" class="menu-link active nav-btn"><i class="bi bi-trophy"></i> Badges</a>
            <div class="accordion accordion-flush" id="accordionExample">
                <div class="accordion-item nav-accordion">
                    <h2 class="accordion-header" id="headingOne">
                        <a href="members.php">
                            <button class="accordion-button collapsed nav-accordion accordion-btn text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNav" aria-expanded="false" aria-controls="collapseNav">
                                <i class="bi bi-people nav-btn"></i> Members
                            </button>
                        </a>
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
            <div class="card">
                <div class="card in-card">
                    <h1>Badges</h1>
                    <div class="card overflow-auto d-flex flex-row flex-nowrap gap-2 card-badges">
                        <button class="btn text-white card in-card achievement" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="./img/son.png" alt="" class="rounded-pill" width="100px" height="100px">
                            <h6 class="text-center">Son😭</h6>
                        </button>
                        <button class="btn text-white card in-card achievement">
                            <img src="./img/ahmad.png" alt="" class="rounded-pill" width="100px" height="100px">
                            <h6 class="text-center">Ahmad</h6>
                        </button>
                        <!-- <button class="btn text-white card in-card achievement">
                            <img src="./img/Fathan.jpg" alt="" class="rounded-pill" width="100px" height="100px">
                            <h6 class="text-center">Fried Rice?</h6>
                        </button>
                        <button class="btn text-white card in-card achievement">
                            <img src="./img/glitched.png" alt="" class="rounded-pill" width="100px" height="100px">
                            <h6 class="text-center">Glitched</h6>
                        </button>
                        <button class="btn text-white card in-card achievement">
                            <img src="./img/true.png" alt="" class="rounded-pill" width="100px" height="100px">
                            <h6 class="text-center">true!</h6>
                        </button>
                        <button class="btn text-white card in-card achievement">
                            <img src="./img/lie.png" alt="" class="rounded-pill" width="100px" height="100px">
                            <h6 class="text-center">LIE!!</h6>
                        </button>
                        <button class="btn text-white card in-card achievement">
                            <img src="./img/boys.png" alt="" class="rounded-pill" width="100px" height="100px">
                            <h6 class="text-center">Damn BOY!</h6>
                        </button>
                        <button class="btn text-white card in-card achievement">
                            <img src="./img/yourfunny.png" alt="" class="rounded-pill" width="100px" height="100px">
                            <h6 class="text-center">ha...</h6>
                        </button>
                        <button class="btn text-white card in-card achievement">
                            <img src="./img/sungod.png" alt="" class="rounded-pill" width="100px" height="100px">
                            <h6 class="text-center">Sun God</h6>
                        </button>
                        <button class="btn text-white card in-card achievement">
                            <img src="./img/sungod.png" alt="" class="rounded-pill" width="100px" height="100px">
                            <h6 class="text-center">penushlash</h6>
                        </button> -->
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

</body>
</html>