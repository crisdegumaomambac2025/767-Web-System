<?php
$page_title = 'Medal';
include_once 'config/database.php';

// Get all medals data
$medalsData = getAllMedals($pdo);
$totalMedals = count($medalsData);
?>

<?php include 'inc/navbar.php'; ?>

<style>
    /* Medals List Specific Styles */
    .main-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .page-header {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
    }

    .page-title {
        font-size: 48px;
        font-weight: 700;
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-bottom: 15px;
        text-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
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
        background: linear-gradient(90deg, #FFD700, #FFA500);
        border-radius: 2px;
    }

    .page-subtitle {
        font-size: 18px;
        color: #cccccc;
        font-weight: 400;
        margin-top: 20px;
        letter-spacing: 1px;
    }

    .search-container {
        display: flex;
        justify-content: center;
        margin-bottom: 30px;
    }

    .search-wrapper {
        position: relative;
        width: 100%;
        max-width: 400px;
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #888888;
        font-size: 16px;
        pointer-events: none;
        z-index: 1;
    }

    .search-input {
        width: 100%;
        padding: 12px 20px 12px 45px;
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 1px solid #404040;
        border-radius: 8px;
        color: #ffffff;
        font-size: 16px;
        outline: none;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        border-color: #FFD700;
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
    }

    .search-input::placeholder {
        color: #888888;
    }

    .stats-bar {
        display: flex;
        justify-content: center;
        gap: 40px;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }

    .stat-card {
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 1px solid #404040;
        border-radius: 4px;
        padding: 20px;
        text-align: center;
        min-width: 120px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: #FFD700;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        color: #cccccc;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 500;
    }

    .medals-table-card {
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 1px solid #404040;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        margin-bottom: 20px;
    }

    .medals-table {
        width: 100%;
        border-collapse: collapse;
        color: #ffffff;
    }

    .medals-table thead {
        background: linear-gradient(135deg, #333333 0%, #262626 100%);
    }

    .medals-table th {
        padding: 15px 12px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        color: #cccccc;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 2px solid #404040;
    }

    .medals-table tbody tr {
        border-bottom: 1px solid #333333;
        transition: background-color 0.3s ease;
    }

    .medals-table tbody tr:hover {
        background-color: rgba(255, 215, 0, 0.05);
    }

    .medals-table tbody tr:last-child {
        border-bottom: none;
    }

    .medals-table td {
        padding: 15px 12px;
        vertical-align: middle;
    }

    /* Column widths */
    .id-col { width: 80px; text-align: center; }
    .image-col { width: 100px; text-align: center; }
    .name-col { min-width: 200px; }
    .description-col { min-width: 300px; }
    .requirement-col { min-width: 250px; }
    .points-col { width: 100px; text-align: center; }
    .created-col { width: 150px; }

    /* Table Medal Image */
    .table-medal-image {
        width: 60px;
        height: 60px;
        border-radius: 2px;
        overflow: hidden;
        border: 2px solid #404040;
        margin: 0 auto;
        background: #1a1a1a;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .medals-table tbody tr:hover .table-medal-image {
        border-color: #FFD700;
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
    }

    .table-medal-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .table-medal-placeholder {
        font-size: 24px;
        color: #666666;
    }

    /* Table Medal Name */
    .table-medal-name {
        font-size: 16px;
        font-weight: 600;
        color: #ffffff;
        margin-bottom: 2px;
    }

    /* Table Description */
    .table-medal-description {
        font-size: 14px;
        color: #cccccc;
        line-height: 1.4;
    }

    /* Table Requirement */
    .table-medal-requirement {
        font-size: 14px;
        color: #cccccc;
        line-height: 1.4;
        font-style: italic;
    }

    /* Table Points */
    .table-medal-points {
        font-size: 16px;
        font-weight: 600;
        color: #FFD700;
        text-align: center;
    }

    /* Table Created Date */
    .table-created-date {
        font-size: 12px;
        color: #888888;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #666666;
    }

    .empty-icon {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-title {
        font-size: 24px;
        margin-bottom: 10px;
        color: #888888;
    }

    .empty-message {
        font-size: 16px;
        color: #666666;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .main-container {
            max-width: 1000px;
            padding: 30px 15px;
        }

        .page-title {
            font-size: 40px;
        }

        .medals-table th,
        .medals-table td {
            padding: 12px;
        }

        .stat-card {
            padding: 18px;
        }

        .search-input {
            padding: 10px 18px 10px 40px;
        }
    }

    @media (max-width: 768px) {
        .main-container {
            padding: 20px 15px;
        }

        .page-title {
            font-size: 32px;
            letter-spacing: 2px;
        }

        .stats-bar {
            gap: 15px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            justify-items: center;
        }

        .stat-card {
            min-width: 100px;
            padding: 12px;
            width: 100%;
            max-width: 140px;
        }

        .stat-number {
            font-size: 28px;
        }

        .stat-label {
            font-size: 13px;
        }

        .search-container {
            margin-bottom: 20px;
        }

        .search-wrapper {
            max-width: none;
        }

        .medals-table-card {
            border: none;
            box-shadow: none;
            background: transparent;
        }

        .medals-table {
            border-collapse: separate;
            border-spacing: 0 15px;
        }

        .medals-table thead {
            display: none;
        }

        .medals-table tbody tr {
            display: block;
            background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
            border: 1px solid #404040;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .medals-table tbody tr:hover {
            background: linear-gradient(135deg, #2d2d2d 0%, #222222 100%);
            border-color: #FFD700;
            box-shadow: 0 4px 20px rgba(255, 215, 0, 0.2);
        }

        .medals-table td {
            display: block;
            padding: 8px 12px;
            border: none;
            border-bottom: 1px solid #333333;
            position: relative;
            padding-left: 120px;
        }

        .medals-table td:last-child {
            border-bottom: none;
        }

        .medals-table td::before {
            content: attr(data-label);
            position: absolute;
            left: 12px;
            top: 8px;
            font-weight: 600;
            color: #FFD700;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .medals-table th,
        .medals-table td {
            padding: 10px 8px;
        }

        .image-col { width: 80px; }
        .name-col { min-width: 150px; }
        .description-col { min-width: 200px; }
        .requirement-col { min-width: 180px; }
        .points-col { width: 80px; }
        .created-col { width: 120px; }

        .table-medal-image {
            width: 50px;
            height: 50px;
        }

        .table-medal-placeholder {
            font-size: 20px;
        }

        .table-medal-name {
            font-size: 14px;
        }

        /* Special handling for image cell */
        .image-cell {
            padding-left: 12px;
            text-align: center;
        }

        .table-medal-image {
            margin: 0;
        }
    }

    @media (max-width: 480px) {
        .page-title {
            font-size: 24px;
            letter-spacing: 1px;
        }

        .page-subtitle {
            font-size: 16px;
        }

        .stats-bar {
            grid-template-columns: repeat(2, 1fr);
            flex-direction: row;
            gap: 10px;
        }

        .stat-card {
            padding: 10px;
            max-width: 120px;
        }

        .stat-number {
            font-size: 24px;
        }

        .stat-label {
            font-size: 12px;
        }

        .search-input {
            font-size: 14px;
            padding: 10px 16px 10px 38px;
        }

        .medals-table tbody tr {
            padding: 12px;
        }

        .medals-table td {
            padding: 6px 12px;
            padding-left: 100px;
            font-size: 12px;
        }

        .medals-table td::before {
            font-size: 11px;
            left: 6px;
            top: 6px;
        }

        .table-medal-name {
            font-size: 13px;
        }

        .table-medal-description {
            font-size: 12px;
        }

        .table-medal-requirement {
            font-size: 12px;
        }

        .table-medal-points {
            font-size: 14px;
        }

        .table-medal-image {
            width: 40px;
            height: 40px;
        }

        .table-medal-placeholder {
            font-size: 16px;
        }

        .image-cell .table-medal-image {
            width: 35px;
            height: 35px;
        }
    }

    @media (max-width: 320px) {
        .main-container {
            padding: 10px 5px;
        }

        .page-title {
            font-size: 20px;
            letter-spacing: 1px;
        }

        .page-subtitle {
            font-size: 14px;
        }

        .stats-bar {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .stat-card {
            min-width: 80px;
            padding: 10px;
            max-width: none;
        }

        .stat-number {
            font-size: 24px;
        }

        .stat-label {
            font-size: 12px;
        }

        .search-input {
            font-size: 13px;
            padding: 8px 14px 8px 36px;
        }

        .medals-table tbody tr {
            padding: 10px;
            margin-bottom: 10px;
        }

        .medals-table td {
            padding: 4px 10px;
            padding-left: 90px;
        }

        .medals-table td::before {
            width: auto;
            font-size: 11px;
            left: 4px;
            top: 4px;
        }

        .table-medal-image {
            width: 30px;
            height: 30px;
        }

        .table-medal-placeholder {
            font-size: 14px;
        }

        .table-medal-name {
            font-size: 12px;
        }

        .table-medal-description {
            font-size: 11px;
        }

        .table-medal-requirement {
            font-size: 11px;
        }

        .table-medal-points {
            font-size: 12px;
        }

        .image-cell .table-medal-image {
            width: 25px;
            height: 25px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('medalSearch');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('.medal-row');
        
        rows.forEach(row => {
            const name = row.querySelector('.table-medal-name').textContent.toLowerCase();
            const description = row.querySelector('.table-medal-description').textContent.toLowerCase();
            const requirement = row.querySelector('.table-medal-requirement').textContent.toLowerCase();
            
            if (name.includes(searchTerm) || description.includes(searchTerm) || requirement.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>

<div class="main-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-medal"></i>
            Medals
        </h1>
        <p class="page-subtitle">Explore Our Achievement System</p>
    </div>

    <?php if (!empty($medalsData)): ?>
        <div class="stats-bar">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalMedals; ?></div>
                <div class="stat-label">Total Medals</div>
            </div>
        </div>

        <div class="search-container">
            <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="medalSearch" class="search-input" placeholder="Search medals by name, description, or requirement...">
            </div>
        </div>

        <div class="medals-table-card">
            <table class="medals-table">
                <thead>
                    <tr>
                        <th class="id-col">ID</th>
                        <th class="image-col">Image</th>
                        <th class="name-col">Medal Name</th>
                        <th class="description-col">Description</th>
                        <th class="requirement-col">Requirement</th>
                        <th class="points-col">Points</th>
                        <th class="created-col">Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($medalsData as $medal): ?>
                        <tr class="medal-row">
                            <td data-label="ID" class="id-cell">
                                <div class="table-medal-id"><?php echo htmlspecialchars($medal['id']); ?></div>
                            </td>
                            <td data-label="Image" class="image-cell">
                                <div class="table-medal-image">
                                    <?php if (!empty($medal['medal_image']) && file_exists('images/medals/' . $medal['medal_image'])): ?>
                                        <img src="images/medals/<?php echo htmlspecialchars($medal['medal_image']); ?>"
                                             alt="<?php echo htmlspecialchars($medal['medal_name']); ?>">
                                    <?php else: ?>
                                        <i class="fas fa-medal table-medal-placeholder"></i>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td data-label="Medal Name" class="name-cell">
                                <div class="table-medal-name"><?php echo htmlspecialchars($medal['medal_name']); ?></div>
                            </td>
                            <td data-label="Description" class="description-cell">
                                <div class="table-medal-description"><?php echo htmlspecialchars($medal['medal_description']); ?></div>
                            </td>
                            <td data-label="Requirement" class="requirement-cell">
                                <div class="table-medal-requirement"><?php echo htmlspecialchars($medal['requirement']); ?></div>
                            </td>
                            <td data-label="Points" class="points-cell">
                                <div class="table-medal-points"><?php echo htmlspecialchars($medal['points']); ?></div>
                            </td>
                            <td data-label="Created" class="created-cell">
                                <div class="table-created-date">
                                    <i class="fas fa-calendar-alt"></i>
                                    <?php echo date('M j, Y', strtotime($medal['created_at'])); ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-medal"></i>
            </div>
            <h2 class="empty-title">No Medals Yet</h2>
            <p class="empty-message">The achievement system is waiting for its first medals!</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>