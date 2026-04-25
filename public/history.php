<div class="container">
    <h2>📊 Work History</h2>
    
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Clock In</th>
                <th>Clock Out</th>
                <th>Total Hours</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM time_entries WHERE user_id = ? ORDER BY clock_in DESC LIMIT 30", [$_SESSION['user_id']]);
        $entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($entries as $entry) {
            $date = date('d/m/Y', strtotime($entry['clock_in']));
            $clockIn = date('H:i', strtotime($entry['clock_in']));
            $clockOut = $entry['clock_out'] ? date('H:i', strtotime($entry['clock_out'])) : '-';
            $hours = $entry['total_seconds'] > 0 ? number_format($entry['total_seconds'] / 3600, 2) : '0.00';
            $class = (!$entry['clock_out'] || $entry['total_seconds'] < 28800) ? 'alert-red' : '';
            
            echo "<tr class=\"$class\">";
            echo "<td>$date</td>";
            echo "<td>$clockIn</td>";
            echo "<td>$clockOut</td>";
            echo "<td>$hours h</td>";
            echo "<td>" . ($entry['clock_out'] ? '✅ Complete' : '⏳ Active') . "</td>";
            echo "</tr>";
        }
        ?>
        </tbody>
    </table>
</div>