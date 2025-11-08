# Kitchen Display Setup Instructions

## Database Migration Required

Before using the Kitchen Display feature, you need to update your database schema to support the 'pending' status.

### Steps:

1. **Open phpMyAdmin** (or your MySQL client)

2. **Select your database**: `etivac_pos`

3. **Run the migration SQL**:
   - Go to the SQL tab
   - Copy and paste the contents of `db/migration_add_pending_status.sql`
   - Click "Go" to execute

   OR run this SQL directly:
   ```sql
   ALTER TABLE `orders` MODIFY COLUMN `status` ENUM('pending', 'completed', 'void') NOT NULL DEFAULT 'pending';
   UPDATE `orders` SET `status` = 'completed' WHERE `status` = 'completed' OR (`status` IS NULL AND `void_reason` IS NULL);
   ```

4. **Verify the update**:
   - Check that the `orders` table now has 'pending' as a valid status
   - Existing completed orders should remain as 'completed'

## Features

### Kitchen Display (`kitchen.php`)
- Shows all pending orders in a card layout
- Real-time timer for each order (starts from order creation time)
- Timer turns **YELLOW** when 10 minutes before 40-minute target
- Timer turns **RED** when over 40 minutes (with pulsing animation)
- "Mark as Done" button to complete orders
- Auto-refreshes every 30 seconds
- Manual refresh button available

### Order Flow
1. **New Order**: When an order is created via POS, it's automatically set to `pending` status
2. **Kitchen View**: Cooks can see all pending orders with timers
3. **Mark as Done**: When order is ready, cook clicks "Mark as Done"
4. **Completed**: Order status changes to `completed` and appears in Recent Orders

### Timer Behavior
- **Blue** (0-30 minutes): Normal status
- **Yellow** (30-40 minutes): Warning - approaching deadline
- **Red** (40+ minutes): Overdue - urgent attention needed

## Access
- Navigate to: `http://localhost/POS-ETIVAC/kitchen.php`
- Or click "Kitchen" in the navigation menu

## Notes
- The page auto-refreshes every 30 seconds to show new orders
- Timers update every second in real-time
- Only pending orders (not voided) are displayed
- Orders are sorted by creation time (oldest first)

