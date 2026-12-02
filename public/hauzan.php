<?php
require 'config.php';

if (empty($_SESSION['logged_in'])) {
    header('Location: index.html');
    exit;
}
?><!DOCTYPE html>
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
            <a href="badge.php" class="menu-link nav-btn"><i class="bi bi-trophy"></i> Badges</a>
            <div class="accordion accordion-flush" id="accordionExample">
                <div class="accordion-item nav-accordion">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button nav-accordion accordion-btn text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNav" aria-expanded="true" aria-controls="collapseNav">
                            <i class="bi bi-people nav-btn"></i> Members
                        </button>
                    </h2>
                    <div id="collapseNav" class="accordion-collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body nav-accordion d-flex flex-column">
                            <h5>X RPL A</h5>
                            <a href="#" class="menu-link active nav-btn"><i class="bi bi-person"></i> Hauzan <span class="badge badge-ope">Operator</span></a>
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
                <div class="d-flex justify-content-between gap-5">
                    <div class="d-flex flex-column justify-content-between">
                        <div>
                            <h1>Hauzan <span class="badge badge-ope">Operator</span></h1>
                            <p>The creator of everything related to this group. The gamer of the group. Has the luck lower than the chances of you getting bitches. If you want to add something to our group, You can give him your ideas.</p>
                            <h6><span class="fst-italic fw-normal">"Think smart or think smarter?"</span> -Hauzan Al-Khawarizmi</h6>
                        </div>
                        <hr>
                        <div>
                            <h4>Data</h4>
                            <div class="d-flex">
                                <div class="w-50">
                                    <p><strong>Name:</strong> Hauzan Al Khawarizmi</p>
                                    <p><strong>Class:</strong> X RPL A</p>
                                    <p><strong>Dorm:</strong> 2.3</p>
                                </div>
                                <div class="w-50">
                                    <p><strong>Role:</strong> Operator</p>
                                    <p><strong>Tag:</strong> Ibvabo AK47</p>
                                    <p><strong>Joined:</strong> 22 September 2026</p>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <div class="card strength-card">
                                <h6>Strength</h6>
                                <h5>Loves Creating</h5>
                                <p>Creates anything from arts, cards, and programs.</p>
                            </div>
                            <div class="card weakness-card">
                                <h6>Weakness</h6>
                                <h5>Easily Stressed</h5>
                                <p>Not so strong emotionally and can't handle too much work.</p>
                            </div>
                            <div class="card objective-card">
                                <h6>Objective</h6>
                                <h5>Wants To Have Fun</h5>
                                <p>Usually the one that joins all of the group to gazebo.</p>
                            </div>
                        </div>
                    </div>
                    <div class="side-banner in-card rounded-5 d-flex align-items-center">
                        <img src="./img/Hauzan.jpg" alt="" class="rounded-5" width="400px" height="400px">
                    </div>
                </div>
            </div>
            
            <div class="card p-4 mt-3">
                <div class="card creations-table">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="text-white">
                                    <tr>
                                        <th>No</th>
                                        <th>Link name</th>
                                        <th>Type</th>
                                        <th>Link</th>
                                    </tr>
                                </thead>
                                <tbody class="text-white">
                                    <tr class="youtube">
                                        <td>1</td>
                                        <td>Ibvabo-hauzan</td>
                                        <td>Youtube <i class="bi bi-youtube"></i></td>
                                        <td><a href="https://www.youtube.com/@Ibvabo-hauzan" target="_blank" class="badge badge-yt">Click me</a></td>
                                    </tr>
                                    <tr class="instagram">
                                        <td>2</td>
                                        <td>ibvabo_hauzan</td>
                                        <td>Instagram <i class="bi bi-instagram"></i></td>
                                        <td><a href="https://www.instagram.com/ibvabo_hauzan/" target="_blank" class="badge badge-ig">Click me</a></td>
                                    </tr>
                                    <tr class="whatsapp">
                                        <td>3</td>
                                        <td>Hauzan Al-Khawarizmi</td>
                                        <td>WhatsApp <i class="bi bi-whatsapp"></i></td>
                                        <td><a href="https://wa.me/6282211105140" target="_blank" class="badge badge-wa">Click me</a></td>
                                    </tr>
                                    <tr class="website">
                                        <td>4</td>
                                        <td>UBAF Dummies Agency Center</td>
                                        <td>Website <i class="bi bi-globe-americas"></i></td>
                                        <td><a href="son.html" class="badge badge-web">Click me</a></td>
                                    </tr>
                                    <tr class="scratch">
                                        <td>5</td>
                                        <td>Cuby's Course</td>
                                        <td>Scratch <i class="bi bi-globe"></i></td>
                                        <td><a href="https://scratch.mit.edu/projects/1144782164" target="_blank" class="badge badge-scr">Click me</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p>want to add something? <button type="button" class="btn btn-a link-primary" data-bs-toggle="modal" data-bs-target="#linkModal">add link</button></p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="modal fade" id="linkModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content in-card text-white">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Link Form</h5>
                    <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="https://formsubmit.co/ibvabohauzan@gmail.com" method="POST" class="panel text-center d-flex flex-column gap-4" id="idea-form">
                        <div class="mb-3">
                            <div class="mb-3">
                            <label for="form-name" class="form-label">Name</label>
                            <input type="text" class="form-control" name="Name" id="form-name" value="Hauzan" readonly>
                        </div>
                        <div class="mb-3 d-flex justify-content-between gap-2">
                            <div class="w-50">
                                <label for="form-link" class="form-label">Link Name</label>
                                <input type="text" class="form-control" name="Link Name" id="form-link" placeholder="Link Name"/>
                            </div>
                            <div class="w-50">
                                <label for="form-type" class="form-label">Link Type</label>
                                <select class="form-select" name="Link Type" id="form-type">
                                    <option value="" selected>Link Type</option>
                                    <option value="Youtube">Youtube</option>
                                    <option value="Instagram">Instagram</option>
                                    <option value="Whatsapp">Whatsapp</option>
                                    <option value="Website">Website</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="form-idea" class="form-label">Link Address</label>
                            <input type="text" class="form-control" name="Idea" id="form-idea" placeholder="Your link"/>
                        </div>
                        <div class="mb-3 d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

</body>
</html>