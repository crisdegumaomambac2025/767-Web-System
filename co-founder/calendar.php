<?php

$page_title = 'Calendar of Events';
include_once '../config/database.php';
include '../config/session.php';

// Require Co-Founder privilege
requirePrivilege('Co-Founder', '../index.php');

$uploadDir = '../images/calendar/';

// Handle add event (image upload onto a specific date)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_event'])) {
    $eventDate = trim($_POST['event_date'] ?? '');
    $eventTitle = trim($_POST['event_title'] ?? '');
    $image = $_FILES['event_image'] ?? null;

    $dateObj = DateTime::createFromFormat('Y-m-d', $eventDate);
    $validDate = $dateObj && $dateObj->format('Y-m-d') === $eventDate;

    if (!$validDate) {
        $_SESSION['error'] = 'Please select a valid date for the event.';
    } elseif (!$image || $image['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = 'Please choose an image to place on this date.';
    } else {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($image['type'], $allowedTypes)) {
            $_SESSION['error'] = 'Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.';
        } elseif ($image['size'] > 5 * 1024 * 1024) { // 5MB limit
            $_SESSION['error'] = 'File size too large. Maximum 5MB allowed.';
        } else {
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileExt = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
            $fileName = 'event_' . $eventDate . '_' . time() . '_' . mt_rand(1000, 9999) . '.' . $fileExt;

            if (move_uploaded_file($image['tmp_name'], $uploadDir . $fileName)) {
                if (addCalendarEvent($pdo, $eventDate, $fileName, $eventTitle, getCurrentUserId())) {
                    $_SESSION['success'] = 'Event added to the calendar!';
                } else {
                    @unlink($uploadDir . $fileName);
                    $_SESSION['error'] = 'Failed to save the event. Please try again.';
                }
            } else {
                $_SESSION['error'] = 'Failed to upload the image.';
            }
        }
    }

    $rMonth = $validDate ? (int)$dateObj->format('n') : (int)date('n');
    $rYear = $validDate ? (int)$dateObj->format('Y') : (int)date('Y');
    header('Location: calendar.php?month=' . $rMonth . '&year=' . $rYear);
    exit;
}

// Handle delete event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_event'])) {
    $eventId = (int)($_POST['event_id'] ?? 0);
    $rMonth = (int)($_POST['current_month'] ?? date('n'));
    $rYear = (int)($_POST['current_year'] ?? date('Y'));

    if ($eventId > 0) {
        $existing = getCalendarEventById($pdo, $eventId);
        if ($existing) {
            $imgPath = $uploadDir . $existing['image'];
            if (deleteCalendarEvent($pdo, $eventId)) {
                if (!empty($existing['image']) && is_file($imgPath)) {
                    @unlink($imgPath);
                }
                $_SESSION['success'] = 'Event removed from the calendar.';
            } else {
                $_SESSION['error'] = 'Failed to remove the event.';
            }
        }
    }
    header('Location: calendar.php?month=' . $rMonth . '&year=' . $rYear);
    exit;
}

// Determine the month/year to display
$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('n');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
if ($month < 1) { $month = 12; $year--; }
if ($month > 12) { $month = 1; $year++; }
if ($year < 1970) { $year = 1970; }
if ($year > 2100) { $year = 2100; }

$firstDayTs = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth = (int)date('t', $firstDayTs);
$startWeekday = (int)date('w', $firstDayTs); // 0 (Sun) .. 6 (Sat)
$monthName = date('F', $firstDayTs);

$prevMonth = $month - 1; $prevYear = $year;
if ($prevMonth < 1) { $prevMonth = 12; $prevYear--; }
$nextMonth = $month + 1; $nextYear = $year;
if ($nextMonth > 12) { $nextMonth = 1; $nextYear++; }

$today = date('Y-m-d');

// Group events by day-of-month
$events = getCalendarEventsForMonth($pdo, $year, $month);
$eventsByDay = [];
foreach ($events as $ev) {
    $dayNum = (int)date('j', strtotime($ev['event_date']));
    $eventsByDay[$dayNum][] = $ev;
}

include 'inc/navbar.php';
?>

<style>
    .main-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .page-header {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
    }

    .page-title {
        font-size: 48px;
        font-weight: 700;
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-bottom: 15px;
        text-shadow: 0 4px 15px rgba(0, 212, 255, 0.3);
        position: relative;
    }

    .page-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background: linear-gradient(90deg, #00d4ff, #0099cc);
        border-radius: 2px;
    }

    .page-subtitle {
        font-size: 18px;
        color: #cccccc;
        font-weight: 400;
        margin-top: 20px;
        letter-spacing: 1px;
    }

    .flash-message {
        max-width: 600px;
        margin: 0 auto 25px;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        font-weight: 500;
    }
    .flash-success {
        background: rgba(108, 207, 127, 0.1);
        border: 1px solid #6bcf7f;
        color: #6bcf7f;
    }
    .flash-error {
        background: rgba(255, 107, 107, 0.1);
        border: 1px solid #ff6b6b;
        color: #ff6b6b;
    }

    /* Calendar toolbar */
    .calendar-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .month-label {
        font-size: 30px;
        font-weight: 700;
        color: #00d4ff;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 0 2px 8px rgba(0, 212, 255, 0.3);
    }

    .nav-buttons {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .month-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 1px solid #444;
        border-radius: 8px;
        color: #ffffff;
        text-decoration: none;
        font-family: 'Rajdhani', sans-serif;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.3s ease;
    }
    .month-btn:hover {
        border-color: #00d4ff;
        box-shadow: 0 0 12px rgba(0, 212, 255, 0.3);
    }
    .month-btn.today-btn {
        background: linear-gradient(135deg, #00d4ff, #0099cc);
        border-color: transparent;
        color: #001018;
    }

    /* Calendar grid */
    .calendar {
        border: 1px solid #444;
        border-radius: 12px;
        overflow: hidden;
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    }

    .weekday-row {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        background: linear-gradient(90deg, #2a2a2a 0%, #1f1f1f 100%);
        border-bottom: 2px solid #444;
    }
    .weekday-cell {
        padding: 14px 8px;
        text-align: center;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #cccccc;
        font-size: 14px;
    }
    .weekday-cell.sun { color: #ff6b6b; }
    .weekday-cell.sat { color: #00d4ff; }

    .days-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
    }

    .day-cell {
        min-height: 150px;
        border-right: 1px solid #333;
        border-bottom: 1px solid #333;
        padding: 8px;
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .day-cell:nth-child(7n) { border-right: none; }
    .day-cell.empty {
        background: rgba(0, 0, 0, 0.25);
    }
    .day-cell.today {
        outline: 2px solid #00d4ff;
        outline-offset: -2px;
        background: rgba(0, 212, 255, 0.06);
    }

    .day-number {
        font-weight: 700;
        font-size: 16px;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .day-cell.today .day-number .num {
        background: #00d4ff;
        color: #001018;
        border-radius: 50%;
        width: 26px;
        height: 26px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .add-day-btn {
        background: none;
        border: 1px dashed #555;
        color: #aaaaaa;
        width: 24px;
        height: 24px;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        transition: all 0.2s ease;
    }
    .add-day-btn:hover {
        border-color: #00d4ff;
        color: #00d4ff;
        background: rgba(0, 212, 255, 0.1);
    }

    .event-thumb {
        position: relative;
        border-radius: 6px;
        overflow: hidden;
        border: 1px solid #444;
        background: #111;
    }
    .event-thumb img {
        width: 100%;
        display: block;
        max-height: 110px;
        object-fit: cover;
        cursor: pointer;
    }
    .event-caption {
        font-size: 11px;
        color: #dddddd;
        padding: 3px 6px;
        background: rgba(0, 0, 0, 0.55);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .event-delete {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 107, 107, 0.9);
        color: #fff;
        font-size: 12px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.2s ease;
    }
    .event-thumb:hover .event-delete { opacity: 1; }

    /* Floating Add Button */
    .floating-add-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #00d4ff, #0099cc);
        border: none;
        border-radius: 50%;
        color: white;
        font-size: 24px;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0, 212, 255, 0.4);
        transition: all 0.3s ease;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .floating-add-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(0, 212, 255, 0.6);
    }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(5px);
    }
    .modal-content {
        background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
        margin: 8% auto;
        padding: 30px;
        border: 1px solid rgba(0, 212, 255, 0.3);
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        animation: modalFadeIn 0.3s ease-out;
    }
    @keyframes modalFadeIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        border-bottom: 1px solid rgba(0, 212, 255, 0.2);
        padding-bottom: 15px;
    }
    .modal-title {
        color: #ffffff;
        font-size: 24px;
        font-weight: 600;
        margin: 0;
    }
    .close-btn {
        background: none;
        border: none;
        color: #cccccc;
        font-size: 28px;
        cursor: pointer;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s ease;
    }
    .close-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
    }
    .form-group { margin-bottom: 20px; }
    .form-label {
        display: block;
        color: #ffffff;
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 16px;
    }
    .form-input,
    .form-select {
        width: 100%;
        padding: 12px 15px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(0, 212, 255, 0.3);
        border-radius: 8px;
        color: #ffffff;
        font-size: 16px;
        font-family: 'Rajdhani', sans-serif;
        transition: all 0.3s ease;
    }
    .form-input:focus,
    .form-select:focus {
        outline: none;
        border-color: #00d4ff;
        box-shadow: 0 0 0 2px rgba(0, 212, 255, 0.2);
        background: rgba(255, 255, 255, 0.15);
    }
    .form-select option { background: #2a2a2a; color: #ffffff; }
    .file-hint {
        color: #999999;
        font-size: 13px;
        margin-top: 6px;
    }
    .submit-btn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #00d4ff, #0099cc);
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
        font-family: 'Rajdhani', sans-serif;
    }
    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 212, 255, 0.4);
    }

    /* Image preview lightbox */
    .lightbox {
        display: none;
        position: fixed;
        z-index: 10001;
        inset: 0;
        background: rgba(0, 0, 0, 0.9);
        align-items: center;
        justify-content: center;
        padding: 30px;
    }
    .lightbox img {
        max-width: 90%;
        max-height: 90%;
        border-radius: 8px;
        box-shadow: 0 8px 40px rgba(0, 0, 0, 0.7);
    }
    .lightbox .close-btn {
        position: absolute;
        top: 20px;
        right: 30px;
        font-size: 40px;
    }

    @media (max-width: 768px) {
        .page-title { font-size: 32px; }
        .day-cell { min-height: 90px; padding: 5px; }
        .day-number { font-size: 13px; }
        .weekday-cell { font-size: 11px; padding: 8px 2px; }
        .event-caption { display: none; }
        .month-label { font-size: 22px; }
        .modal-content { margin: 12% auto; padding: 20px; width: 95%; }
    }
</style>

<div class="main-container">
    <div class="page-header">
        <h1 class="page-title">Calendar of Events</h1>
        <p class="page-subtitle">Plan and showcase 767 Gaming events &mdash; add an event image to any date.</p>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="flash-message flash-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="flash-message flash-error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="calendar-toolbar">
        <div class="month-label"><?php echo htmlspecialchars($monthName . ' ' . $year); ?></div>
        <div class="nav-buttons">
            <a class="month-btn" href="calendar.php?month=<?php echo $prevMonth; ?>&year=<?php echo $prevYear; ?>">
                <i class="fas fa-chevron-left"></i> Prev
            </a>
            <a class="month-btn today-btn" href="calendar.php">
                <i class="fas fa-calendar-day"></i> Today
            </a>
            <a class="month-btn" href="calendar.php?month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>">
                Next <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>

    <div class="calendar">
        <div class="weekday-row">
            <div class="weekday-cell sun">Sunday</div>
            <div class="weekday-cell">Monday</div>
            <div class="weekday-cell">Tuesday</div>
            <div class="weekday-cell">Wednesday</div>
            <div class="weekday-cell">Thursday</div>
            <div class="weekday-cell">Friday</div>
            <div class="weekday-cell sat">Saturday</div>
        </div>
        <div class="days-grid">
            <?php
            // Leading blank cells before the 1st of the month
            for ($i = 0; $i < $startWeekday; $i++) {
                echo '<div class="day-cell empty"></div>';
            }

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day);
                $isToday = ($dateStr === $today);
                $dayEvents = $eventsByDay[$day] ?? [];
                ?>
                <div class="day-cell<?php echo $isToday ? ' today' : ''; ?>">
                    <div class="day-number">
                        <span class="num"><?php echo $day; ?></span>
                        <button type="button" class="add-day-btn" title="Add event image"
                                onclick="openModal('<?php echo $dateStr; ?>')">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <?php foreach ($dayEvents as $ev): ?>
                        <div class="event-thumb">
                            <img src="../images/calendar/<?php echo htmlspecialchars($ev['image']); ?>"
                                 alt="<?php echo htmlspecialchars($ev['title'] ?? 'Event'); ?>"
                                 onclick="openLightbox(this.src)">
                            <form method="POST" action="calendar.php" style="margin:0;"
                                  onsubmit="return confirm('Remove this event image?');">
                                <input type="hidden" name="event_id" value="<?php echo (int)$ev['id']; ?>">
                                <input type="hidden" name="current_month" value="<?php echo $month; ?>">
                                <input type="hidden" name="current_year" value="<?php echo $year; ?>">
                                <button type="submit" name="delete_event" class="event-delete" title="Remove">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                            <?php if (!empty($ev['title'])): ?>
                                <div class="event-caption"><?php echo htmlspecialchars($ev['title']); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php
            }

            // Trailing blank cells to complete the final week
            $totalCells = $startWeekday + $daysInMonth;
            $trailing = (7 - ($totalCells % 7)) % 7;
            for ($i = 0; $i < $trailing; $i++) {
                echo '<div class="day-cell empty"></div>';
            }
            ?>
        </div>
    </div>
</div>

<!-- Floating Add Button -->
<button class="floating-add-btn" onclick="openModal('')" title="Add an event">
    <i class="fas fa-plus"></i>
</button>

<!-- Add Event Modal -->
<div id="addEventModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title"><i class="fas fa-calendar-plus"></i> Add Event</h2>
            <button class="close-btn" onclick="closeModal()">&times;</button>
        </div>
        <form method="POST" action="calendar.php" enctype="multipart/form-data" id="addEventForm">
            <div class="form-group">
                <label class="form-label" for="event_date"><i class="fas fa-calendar-alt"></i> Date</label>
                <input type="date" class="form-input" id="event_date" name="event_date" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="event_title"><i class="fas fa-heading"></i> Title <span style="color:#999;font-weight:400;">(optional)</span></label>
                <input type="text" class="form-input" id="event_title" name="event_title" maxlength="255" placeholder="e.g. Booster Time!!">
            </div>
            <div class="form-group">
                <label class="form-label" for="event_image"><i class="fas fa-image"></i> Event Image</label>
                <input type="file" class="form-input" id="event_image" name="event_image" accept="image/png,image/jpeg,image/gif,image/webp" required>
                <div class="file-hint">JPG, PNG, GIF, or WEBP &mdash; up to 5MB.</div>
            </div>
            <button type="submit" name="add_event" class="submit-btn">
                <i class="fas fa-plus"></i> Add to Calendar
            </button>
        </form>
    </div>
</div>

<!-- Image Lightbox -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <button class="close-btn" onclick="closeLightbox()">&times;</button>
    <img id="lightbox-img" src="" alt="Event image">
</div>

<script>
    const modal = document.getElementById('addEventModal');
    const dateInput = document.getElementById('event_date');

    function openModal(dateStr) {
        if (dateStr) {
            dateInput.value = dateStr;
        }
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
        document.getElementById('addEventForm').reset();
    }
    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    function openLightbox(src) {
        lightboxImg.src = src;
        lightbox.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    function closeLightbox() {
        lightbox.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
            closeLightbox();
        }
    });
</script>

</body>
</html>
