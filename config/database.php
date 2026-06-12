<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', '767');

// Create database connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USERNAME,
        DB_PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    
    // Set MySQL timezone to Asia/Hong_Kong for consistent timestamps
    $pdo->exec("SET time_zone = '+08:00'");
    
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Function to get awardees data with user information
function getAwardeesData($pdo, $limit = null) {
    try {
        $sql = "SELECT
                a.id as awardees_id,
                m.medal_name,
                m.medal_description,
                m.requirement,
                m.points,
                m.medal_image,
                a.created_at as achievement_date,
                u.id as user_id,
                u.name,
                r.rank_name as rank,
                r.rank_icon,
                u.profile_picture,
                u.created_at as join_date
            FROM awardees a
            INNER JOIN users u ON a.user_id = u.id
            INNER JOIN ranks r ON u.rank_id = r.id
            INNER JOIN medals m ON a.medal_id = m.id
            ORDER BY
                CASE
                    WHEN r.rank_name = 'Founder' THEN 1
                    WHEN r.rank_name = 'Co-Founder' THEN 2
                    WHEN r.rank_name = 'Leader' THEN 3
                    WHEN r.rank_name = 'OG' THEN 4
                END ASC, u.created_at ASC";

        if ($limit) {
            $sql .= " LIMIT :limit";
        }

        $stmt = $pdo->prepare($sql);

        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching awardees data: " . $e->getMessage());
        return [];
    }
}

// Function to get all users (for member list)
function getAllUsers($pdo, $limit = null) {
    try {
        $sql = "SELECT u.id, u.profile_picture, u.name, r.rank_name as rank, r.rank_icon, u.status, u.created_at, u.special_role FROM users u INNER JOIN ranks r ON u.rank_id = r.id WHERE u.status != 'Kicked' ORDER BY
                CASE
                    WHEN r.rank_name = 'Founder' THEN 1
                    WHEN r.rank_name = 'Co-Founder' THEN 2
                    WHEN r.rank_name = 'Leader' THEN 3
                    WHEN r.rank_name = 'OG' THEN 4
                END ASC, u.created_at ASC";

        if ($limit) {
            $sql .= " LIMIT :limit";
        }

        $stmt = $pdo->prepare($sql);

        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching users data: " . $e->getMessage());
        return [];
    }
}

// Function to get user with awardees achievement
function getUserWithAchievement($pdo, $userId) {
    try {
        $sql = "SELECT
                u.*,
                r.rank_name as rank,
                r.rank_icon,
                m.medal_name,
                m.medal_image,
                a.created_at as achievement_date
            FROM users u
            LEFT JOIN ranks r ON u.rank_id = r.id
            LEFT JOIN awardees a ON u.id = a.user_id
            LEFT JOIN medals m ON a.medal_id = m.id
            WHERE u.id = :user_id";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching user with achievement: " . $e->getMessage());
        return null;
    }
}

// Function to get all user achievements
function getUserAchievements($pdo, $userId) {
    try {
        $sql = "SELECT
                m.medal_name,
                m.medal_description,
                m.requirement,
                m.medal_image,
                a.created_at as achievement_date
            FROM awardees a
            INNER JOIN medals m ON a.medal_id = m.id
            WHERE a.user_id = :user_id
            ORDER BY a.created_at DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching user achievements: " . $e->getMessage());
        return [];
    }
}

// Function to get all medals
function getAllMedals($pdo) {
    try {
        $sql = "SELECT id, medal_name, medal_description, requirement, points, medal_image, created_at, updated_at FROM medals ORDER BY created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching medals data: " . $e->getMessage());
        return [];
    }
}

// Function to get all games
function getAllGames($pdo) {
    try {
        $sql = "SELECT id, game_icon, game_name, game_description, created_at, updated_at FROM games ORDER BY created_at ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching games data: " . $e->getMessage());
        return [];
    }
}

// Function to get all matches with game information
function getAllMatches($pdo) {
    try {
        $sql = "SELECT 
                m.id, 
                m.game_id, 
                m.group_a_name, 
                m.group_a_score, 
                m.group_b_name, 
                m.group_b_score, 
                m.match_date, 
                g.game_name, 
                g.game_icon
            FROM matches m
            INNER JOIN games g ON m.game_id = g.id
            ORDER BY m.match_date DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching matches data: " . $e->getMessage());
        return [];
    }
}

// Function to get match statistics for group '767'
function getMatchStats($pdo) {
    try {
        $sql = "SELECT 
                COUNT(*) as total_matches,
                SUM(CASE WHEN group_a_name = '767' AND group_a_score > group_b_score THEN 1 
                         WHEN group_b_name = '767' AND group_b_score > group_a_score THEN 1 
                         ELSE 0 END) as wins,
                SUM(CASE WHEN group_a_name = '767' AND group_a_score < group_b_score THEN 1 
                         WHEN group_b_name = '767' AND group_b_score < group_a_score THEN 1 
                         ELSE 0 END) as losses
            FROM matches 
            WHERE group_a_name = '767' OR group_b_name = '767'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching match stats: " . $e->getMessage());
        return ['total_matches' => 0, 'wins' => 0, 'losses' => 0];
    }
}

// Function to add a new match
function addMatch($pdo, $gameId, $groupAName, $groupAScore, $groupBName, $groupBScore, $matchDate = null) {
    try {
        $sql = "INSERT INTO matches (game_id, group_a_name, group_a_score, group_b_name, group_b_score, match_date) 
                VALUES (:game_id, :group_a_name, :group_a_score, :group_b_name, :group_b_score, :match_date)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':game_id', $gameId, PDO::PARAM_INT);
        $stmt->bindParam(':group_a_name', $groupAName, PDO::PARAM_STR);
        $stmt->bindParam(':group_a_score', $groupAScore, PDO::PARAM_INT);
        $stmt->bindParam(':group_b_name', $groupBName, PDO::PARAM_STR);
        $stmt->bindParam(':group_b_score', $groupBScore, PDO::PARAM_INT);
        $stmt->bindParam(':match_date', $matchDate, PDO::PARAM_STR);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error adding match: " . $e->getMessage());
        return false;
    }
}

// Function to delete a match
function deleteMatch($pdo, $matchId) {
    try {
        $sql = "DELETE FROM matches WHERE id = :match_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':match_id', $matchId, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error deleting match: " . $e->getMessage());
        return false;
    }
}

// Function to update a match
function updateMatch($pdo, $matchId, $gameId, $groupAName, $groupAScore, $groupBName, $groupBScore, $matchDate) {
    try {
        $sql = "UPDATE matches SET game_id = :game_id, group_a_name = :group_a_name, group_a_score = :group_a_score, group_b_name = :group_b_name, group_b_score = :group_b_score, match_date = :match_date WHERE id = :match_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':match_id', $matchId, PDO::PARAM_INT);
        $stmt->bindParam(':game_id', $gameId, PDO::PARAM_INT);
        $stmt->bindParam(':group_a_name', $groupAName, PDO::PARAM_STR);
        $stmt->bindParam(':group_a_score', $groupAScore, PDO::PARAM_INT);
        $stmt->bindParam(':group_b_name', $groupBName, PDO::PARAM_STR);
        $stmt->bindParam(':group_b_score', $groupBScore, PDO::PARAM_INT);
        $stmt->bindParam(':match_date', $matchDate, PDO::PARAM_STR);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error updating match: " . $e->getMessage());
        return false;
    }
}

// Function to get total games count
function getTotalGamesCount($pdo) {
    try {
        $sql = "SELECT COUNT(*) as total FROM games";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    } catch (PDOException $e) {
        error_log("Error fetching games count: " . $e->getMessage());
        return 0;
    }
}

// Function to get rank color class
function getRankColorClass($rank) {
    switch ($rank) {
        case 'Founder':
            return 'rank-founder';
        case 'Co-Founder':
            return 'rank-cofounder';
        case 'Leader':
            return 'rank-leader';
        case 'OG':
            return 'rank-og';
        default:
            return 'rank-default';
    }
}

// Function to get rank icon
function getRankIcon($rank) {
    switch ($rank) {
        case 'Founder':
            return 'fas fa-crown';
        case 'Co-Founder':
            return 'fas fa-gem';
        case 'Leader':
            return 'fas fa-star';
        case 'OG':
            return 'fas fa-shield-alt';
        default:
            return 'fas fa-user';
    }
}

// Function to format rank display
function formatRankDisplay($rank) {
    return str_replace('-', ' ', ucfirst(strtolower($rank)));
}

// Function to get all warnings with user information
function getAllWarnings($pdo) {
    try {
        $sql = "SELECT 
                w.id,
                w.user_id,
                w.issued_by,
                w.reason,
                w.severity,
                w.created_at,
                w.updated_at,
                u.name as user_name,
                r.rank_name as user_rank,
                issuer.name as issuer_name,
                issuer_r.rank_name as issuer_rank
            FROM warnings w
            INNER JOIN users u ON w.user_id = u.id
            INNER JOIN ranks r ON u.rank_id = r.id
            LEFT JOIN users issuer ON w.issued_by = issuer.id
            LEFT JOIN ranks issuer_r ON issuer.rank_id = issuer_r.id
            ORDER BY w.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching warnings data: " . $e->getMessage());
        return [];
    }
}

// Function to add an award to a user
function addAward($pdo, $userId, $medalId) {
    try {
        $sql = "INSERT INTO awardees (user_id, medal_id) VALUES (:user_id, :medal_id)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':medal_id', $medalId, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error adding award: " . $e->getMessage());
        return false;
    }
}

// Function to update user status
function updateUserStatus($pdo, $userId, $status) {
    try {
        $sql = "UPDATE users SET status = :status WHERE id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error updating user status: " . $e->getMessage());
        return false;
    }
}

// Function to promote user to a new rank
function promoteUser($pdo, $userId, $newRank) {
    try {
        // First get the rank_id for the new rank
        $sql = "SELECT id FROM ranks WHERE rank_name = :rank_name";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':rank_name', $newRank, PDO::PARAM_STR);
        $stmt->execute();
        $rank = $stmt->fetch();
        
        if (!$rank) {
            error_log("Rank not found: " . $newRank);
            return false;
        }
        
        // Update user rank_id and role
        $sql = "UPDATE users SET rank_id = :rank_id, role_id = :role_id WHERE id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':rank_id', $rank['id'], PDO::PARAM_INT);
        $stmt->bindParam(':role_id', $rank['id'], PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error promoting user: " . $e->getMessage());
        return false;
    }
}

// Function to get all ranks
function getAllRanks($pdo) {
    try {
        $sql = "SELECT id, rank_name, rank_icon FROM ranks ORDER BY 
                CASE
                    WHEN rank_name = 'Founder' THEN 1
                    WHEN rank_name = 'Co-Founder' THEN 2
                    WHEN rank_name = 'Leader' THEN 3
                    WHEN rank_name = 'OG' THEN 4
                END ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching ranks: " . $e->getMessage());
        return [];
    }
}

// Function to add a new user
function addUser($pdo, $name, $rankId, $username, $password, $status = 'Active') {
    try {
        $hashedPassword = hash_password($password);
        $sql = "INSERT INTO users (name, rank_id, username, password, status, role_id) VALUES (:name, :rank_id, :username, :password, :status, :role_id)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':rank_id', $rankId, PDO::PARAM_INT);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':role_id', $rankId, PDO::PARAM_INT); // Assuming role_id same as rank_id
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error adding user: " . $e->getMessage());
        return false;
    }
}

// Function to get all history entries
function getAllHistory($pdo) {
    try {
        $sql = "SELECT paragraph, created_at, updated_at FROM history ORDER BY created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching history data: " . $e->getMessage());
        return [];
    }
}

// Function to get about us paragraph
function getAboutUs($pdo) {
    try {
        $sql = "SELECT paragraph FROM about_us ORDER BY created_at DESC LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result ? $result['paragraph'] : '';
    } catch (PDOException $e) {
        error_log("Error fetching about us data: " . $e->getMessage());
        return '';
    }
}

// Function to add a new warning
function addWarning($pdo, $userId, $issuedBy, $reason, $severity = '1') {
    try {
        $sql = "INSERT INTO warnings (user_id, issued_by, reason, severity) VALUES (:user_id, :issued_by, :reason, :severity)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':issued_by', $issuedBy, PDO::PARAM_INT);
        $stmt->bindParam(':reason', $reason, PDO::PARAM_STR);
        $stmt->bindParam(':severity', $severity, PDO::PARAM_STR);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error adding warning: " . $e->getMessage());
        return false;
    }
}

// Function to get users for dropdown (excluding the current user to prevent self-warning)
function getUsersForWarning($pdo, $excludeUserId = null) {
    try {
        $sql = "SELECT u.id, u.name, r.rank_name as rank 
                FROM users u 
                INNER JOIN ranks r ON u.rank_id = r.id 
                WHERE u.status != 'Kicked' AND (u.special_role IS NULL OR u.special_role != 'Owner')";
        
        if ($excludeUserId) {
            $sql .= " AND u.id != :exclude_user_id";
        }
        
        $sql .= " ORDER BY 
                CASE
                    WHEN r.rank_name = 'Founder' THEN 1
                    WHEN r.rank_name = 'Co-Founder' THEN 2
                    WHEN r.rank_name = 'Leader' THEN 3
                    WHEN r.rank_name = 'OG' THEN 4
                END ASC, u.name ASC";
        
        $stmt = $pdo->prepare($sql);
        
        if ($excludeUserId) {
            $stmt->bindParam(':exclude_user_id', $excludeUserId, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching users for warning: " . $e->getMessage());
        return [];
    }
}

// Function to update a warning
function updateWarning($pdo, $warningId, $userId, $reason, $severity) {
    try {
        $sql = "UPDATE warnings SET user_id = :user_id, reason = :reason, severity = :severity, updated_at = NOW() WHERE id = :warning_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':warning_id', $warningId, PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':reason', $reason, PDO::PARAM_STR);
        $stmt->bindParam(':severity', $severity, PDO::PARAM_STR);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error updating warning: " . $e->getMessage());
        return false;
    }
}

// Function to delete a warning
function deleteWarning($pdo, $warningId) {
    try {
        $sql = "DELETE FROM warnings WHERE id = :warning_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':warning_id', $warningId, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error deleting warning: " . $e->getMessage());
        return false;
    }
}

// Function to get a single warning by ID
function getWarningById($pdo, $warningId) {
    try {
        $sql = "SELECT 
                w.id,
                w.user_id,
                w.issued_by,
                w.reason,
                w.severity,
                w.created_at,
                w.updated_at,
                u.name as user_name,
                r.rank_name as user_rank
            FROM warnings w
            INNER JOIN users u ON w.user_id = u.id
            INNER JOIN ranks r ON u.rank_id = r.id
            WHERE w.id = :warning_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':warning_id', $warningId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching warning by ID: " . $e->getMessage());
        return null;
    }
}

// Function to get the highest severity warning for a user
function getHighestSeverityForUser($pdo, $userId) {
    try {
        $sql = "SELECT MAX(CAST(severity AS UNSIGNED)) as highest_severity FROM warnings WHERE user_id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['highest_severity'] ? (int)$result['highest_severity'] : 0;
    } catch (PDOException $e) {
        error_log("Error fetching highest severity for user: " . $e->getMessage());
        return 0;
    }
}

// Function to get all calendar events for a given month/year
function getCalendarEventsForMonth($pdo, $year, $month) {
    try {
        $sql = "SELECT c.id, c.event_date, c.title, c.image, c.created_by, c.created_at, u.name AS created_by_name
                FROM calendar_events c
                LEFT JOIN users u ON c.created_by = u.id
                WHERE YEAR(c.event_date) = :year AND MONTH(c.event_date) = :month
                ORDER BY c.event_date ASC, c.id ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':year', (int)$year, PDO::PARAM_INT);
        $stmt->bindValue(':month', (int)$month, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching calendar events: " . $e->getMessage());
        return [];
    }
}

// Function to get a single calendar event by ID
function getCalendarEventById($pdo, $id) {
    try {
        $stmt = $pdo->prepare("SELECT id, event_date, title, image, created_by FROM calendar_events WHERE id = :id");
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching calendar event by ID: " . $e->getMessage());
        return false;
    }
}

// Function to add a calendar event (with an uploaded image)
function addCalendarEvent($pdo, $eventDate, $image, $title = null, $createdBy = null) {
    try {
        $stmt = $pdo->prepare("INSERT INTO calendar_events (event_date, title, image, created_by)
                               VALUES (:event_date, :title, :image, :created_by)");
        $stmt->bindValue(':event_date', $eventDate);
        $stmt->bindValue(':title', ($title !== null && $title !== '') ? $title : null);
        $stmt->bindValue(':image', $image);
        if ($createdBy !== null) {
            $stmt->bindValue(':created_by', (int)$createdBy, PDO::PARAM_INT);
        } else {
            $stmt->bindValue(':created_by', null, PDO::PARAM_NULL);
        }
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error adding calendar event: " . $e->getMessage());
        return false;
    }
}

// Function to delete a calendar event
function deleteCalendarEvent($pdo, $id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM calendar_events WHERE id = :id");
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error deleting calendar event: " . $e->getMessage());
        return false;
    }
}
?>