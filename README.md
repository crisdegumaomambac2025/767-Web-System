# 767 Gaming Awardees & Member System

A sleek, responsive, and gaming-inspired awardees and member management system built with PHP, MySQL, and modern CSS design.

## Features

- **Gaming-Style Design**: Minimalist yet professional design with gaming aesthetics
- **Responsive Layout**: Fully responsive design that works on all devices
- **Panel Cards**: Clean card-based layout instead of traditional tables
- **Dual Systems**: Awardees listings and comprehensive member profiles
- **Rank System**: Four-tier ranking system (Founder, Co-Founder, Leader, OG)
- **Member Stats**: Games played, wins, win rates, and status tracking
- **Medal System**: Display medals for champions
- **Animated UI**: Smooth animations and hover effects
- **Modular Structure**: Separated navbar and database components

## Design Specifications

- **Color Scheme**: White, gray, and dark gray gradients
- **Typography**: Rajdhani font family for gaming aesthetics
- **Border Radius**: Subtle, minimal border-radius (6px-12px)
- **Icons**: Font Awesome icons for enhanced visual appeal
- **Animations**: Smooth CSS transitions and hover effects

## Installation

1. **Database Setup**:
   - Create a database named `tgt`
   - Import the proper table structure: `database/proper_tables.sql`
   - (Optional) Import sample data: `database/proper_sample_data.sql`

2. **File Structure**:
   ```
   tgt/
   ├── awardees.php          # Main awardees page
   ├── member_list.php          # Member directory page
   ├── inc/
   │   ├── navbar.php          # Navigation component
   │   └── database.php        # Database connection & functions
   ├── database/
   │   ├── proper_tables.sql       # Proper table structure with foreign keys
   │   ├── proper_sample_data.sql  # Sample data for both tables
   │   ├── database_tables.sql     # Legacy table structure
   │   ├── tgt.sql                 # Full database export
   │   └── sample_data.sql         # Legacy sample data
   └── assets/
       └── medals/              # Medal images directory
   ```

3. **Configuration**:
   - Update database credentials in `inc/database.php`
   - Ensure your web server has PHP and MySQL enabled
   - Place medal images in `assets/medals/` directory

## Usage

1. **Awardees**: Navigate to `awardees.php` to view members who have earned medals
2. **Members**: Navigate to `member_list.php` to view all community members
3. The navbar provides easy navigation between both sections

## Rank Hierarchy

1. **Founder** - Gold gradient with crown icon
2. **Co-Founder** - Silver gradient with gem icon
3. **Leader** - Blue gradient with star icon
4. **OG** - Purple gradient with shield icon

## Customization

- **Colors**: Modify CSS variables in the style sections
- **Ranks**: Add new ranks by updating the database enum and PHP functions
- **Layout**: Adjust grid layout and card styling in CSS
- **Animations**: Customize transition effects and hover states

## Database Schema

### Users Table
```sql
CREATE TABLE users (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  rank ENUM('Founder','Co-Founder','Leader','OG') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Awardees Table (with Foreign Key)
```sql
CREATE TABLE awardees (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  user_id INT(11) NOT NULL,
  medal_id INT(11) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (medal_id) REFERENCES medals(id) ON DELETE CASCADE ON UPDATE CASCADE
);
```

**Note**: The awardees table references the users and medals tables with foreign key relationships, ensuring data integrity.

## Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance Features

- Optimized CSS Grid layout
- Lazy loading ready
- Minimal JavaScript
- Efficient database queries
- Responsive images

---

Built with ❤️ for the 767 Gaming community