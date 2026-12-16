<?php
require_once "db.php";

$message = "";
if (isset($_GET["status"])) {
    if ($_GET["status"] === "checkedin") $message = "Visit checked in successfully.";
    if ($_GET["status"] === "checkedout") $message = "Check-out recorded successfully.";
}

$stmt = $pdo->query("SELECT * FROM visits ORDER BY id DESC LIMIT 30");
$visits = $stmt->fetchAll(PDO::FETCH_ASSOC);
$activeStmt = $pdo->query("SELECT COUNT(*) FROM visits WHERE time_out IS NULL");
$activeCount = $activeStmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ritty's Pilates Studio & Spa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Allura&family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">
        <span class="brand-script">Ritty's</span>
        <span class="brand-small">PILATES STUDIO <i>&</i> SPA</span>
    </a>
    <nav>
        <a href="#welcome">Welcome</a>
        <a href="#services">Our services</a>
        <a href="#checkin">Member check-in</a>
        <a href="#records">Visit records</a>
    </nav>
    <a class="phone-link" href="tel:+254705203842">Call the studio</a>
</header>

<main>
    <section class="hero" id="welcome">
        <div class="hero-shade"></div>
        <div class="hero-content">
            <p class="eyebrow">A LITTLE SPACE TO FEEL GOOD</p>
            <h1>Move gently.<br><em>Feel beautifully.</em></h1>
            <p class="hero-copy">Welcome to Ritty's — your feminine wellness space for mindful movement and a little well-deserved self-care.</p>
            <a class="button button-light" href="#checkin">Member check-in <span>↗</span></a>
        </div>
        <div class="hero-note">KILIFI <span>·</span> BAOBAB PLAZA</div>
    </section>

    <section class="intro section-wrap">
        <div>
            <p class="eyebrow pink-text">WELCOME TO YOUR RESET</p>
            <h2>A moment for <em>you.</em></h2>
        </div>
        <p class="intro-copy">From mindful Pilates sessions to soothing spa treatments, Ritty's Pilates Studio & Spa is a place to slow down, recharge and take care of yourself.</p>
    </section>

    <section class="services section-wrap" id="services">
        <div class="section-heading">
            <div>
                <p class="eyebrow pink-text">MOVE & UNWIND</p>
                <h2>Our <em>services</em></h2>
            </div>
            <p>Choose what brings you in today.</p>
        </div>
        <div class="service-grid">
            <article class="service-card featured-card">
                <span class="service-number">01 / PILATES</span>
                <div class="service-icon">✳</div>
                <h3>Reformer Pilates</h3>
                <p>Controlled movement and mindful strength using the reformer machine.</p>
            </article>
            <article class="service-card">
                <span class="service-number">02 / PILATES</span>
                <div class="service-icon">♡</div>
                <h3>Beginner Pilates</h3>
                <p>A welcoming introduction to Pilates, movement and body awareness.</p>
            </article>
            <article class="service-card">
                <span class="service-number">03 / SPA</span>
                <div class="service-icon">✧</div>
                <h3>Body Scrub</h3>
                <p>A refreshing body-care treatment for a soft, renewed feeling.</p>
            </article>
            <article class="service-card">
                <span class="service-number">04 / SPA</span>
                <div class="service-icon">☼</div>
                <h3>Relief Massage</h3>
                <p>A relaxing massage designed to help you unwind and feel restored.</p>
            </article>
            <article class="service-card">
                <span class="service-number">05 / SPA</span>
                <div class="service-icon">❀</div>
                <h3>Facial</h3>
                <p>A little facial-care moment to refresh and pamper your skin.</p>
            </article>
        </div>
    </section>

    <section class="checkin-section" id="checkin">
        <div class="checkin-inner">
            <div class="checkin-copy">
                <p class="eyebrow">YOUR VISIT STARTS HERE</p>
                <h2>Let's get you <em>checked in.</em></h2>
                <p>Visiting us today? Enter your details below and our team will record your arrival.</p>
                <div class="live-count"><span class="live-dot"></span><strong><?php echo (int)$activeCount; ?></strong> currently checked in</div>
            </div>
            <form class="visit-form" action="checkin.php" method="POST" id="visitForm">
                <div class="form-title">
                    <span>NEW VISIT</span>
                    <span class="form-flower">✿</span>
                </div>
                <label for="full_name">Full name</label>
                <input type="text" id="full_name" name="full_name" placeholder="Enter member's full name" required maxlength="100">

                <label for="phone">Phone number</label>
                <input type="tel" id="phone" name="phone" placeholder="e.g. 07XXXXXXXX" required maxlength="20">

                <label for="service">Service</label>
                <select id="service" name="service" required>
                    <option value="">Choose a service</option>
                    <option>Reformer Pilates</option>
                    <option>Beginner Pilates</option>
                    <option>Body Scrub</option>
                    <option>Relief Massage</option>
                    <option>Facial</option>
                </select>

                <label for="notes">Additional note <span>(optional)</span></label>
                <textarea id="notes" name="notes" rows="2" placeholder="Anything the team should know?"></textarea>

                <button class="button button-dark" type="submit">Check in <span>↗</span></button>
                <p class="form-footnote">Your arrival time will be recorded automatically.</p>
            </form>
        </div>
    </section>

    <section class="records section-wrap" id="records">
        <div class="section-heading records-heading">
            <div>
                <p class="eyebrow pink-text">STUDIO FRONT DESK</p>
                <h2>Today's visit <em>log</em></h2>
            </div>
            <span class="record-tag">LATEST 30 VISITS</span>
        </div>
        <?php if ($message !== ""): ?>
            <div class="success-message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Member</th><th>Phone</th><th>Service</th><th>Time in</th><th>Time out</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php if (!$visits): ?>
                    <tr><td colspan="7" class="empty-row">No visits recorded yet. New check-ins will appear here.</td></tr>
                <?php else: ?>
                    <?php foreach ($visits as $visit): ?>
                    <tr>
                        <td class="member-name"><?php echo htmlspecialchars($visit["full_name"]); ?></td>
                        <td><?php echo htmlspecialchars($visit["phone"]); ?></td>
                        <td><?php echo htmlspecialchars($visit["service"]); ?></td>
                        <td><?php echo date("d M, h:i A", strtotime($visit["time_in"])); ?></td>
                        <td><?php echo $visit["time_out"] ? date("d M, h:i A", strtotime($visit["time_out"])) : "—"; ?></td>
                        <td><span class="status <?php echo $visit["time_out"] ? "done" : "inside"; ?>"><?php echo $visit["time_out"] ? "Completed" : "Checked in"; ?></span></td>
                        <td>
                        <?php if (!$visit["time_out"]): ?>
                            <form action="checkout.php" method="POST" class="checkout-form" onsubmit="return confirm('Record check-out for this visit?');">
                                <input type="hidden" name="visit_id" value="<?php echo (int)$visit["id"]; ?>">
                                <button type="submit" class="checkout-button">Check out</button>
                            </form>
                        <?php else: ?>
                            <span class="muted-dash">Done</span>
                        <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<footer>
    <a class="footer-brand" href="#welcome"><span class="brand-script">Ritty's</span><span class="brand-small">PILATES STUDIO <i>&</i> SPA</span></a>
    <p>Baobab Plaza, Kilifi · <a href="tel:+254705203842">+254 705 203 842</a></p>
    <span>MADE FOR YOUR WELLNESS ♡</span>
</footer>
<script src="script.js"></script>
</body>
</html>