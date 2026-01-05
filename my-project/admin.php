<?php
session_start();

// ÝŒÁ
if (!(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true)) {
    header('Location: login.php');
    exit;
}

// {ú
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: login.php');
    exit;
}

// ólQ@„¾n
$success_message = '';
$error_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['redirect_url'])) {
    $redirect_url = trim($_POST['redirect_url']);
    // €U„URLŒÁ
    if (filter_var($redirect_url, FILTER_VALIDATE_URL)) {
        file_put_contents('redirect_url.txt', $redirect_url);
        $success_message = "ólQ@òŸô°";
    } else {
        $error_message = "÷“e	H„URLÅ{+http://https://	";
    }
}
 
// ûÖSM¾n„ólQ@
$current_redirect_url = file_exists('redirect_url.txt') ? file_get_contents('redirect_url.txt') : '';

// Ø·0þAPI Key
$amap_key = '1e09810cf9777dffd8bb5157407335bd';

// Plbýp
function convertCoordinates($longitude, $latitude, $amap_key) {
    $url = "https://restapi.amap.com/v3/assistant/coordinate/convert?locations={$longitude},{$latitude}&coordsys=gps&key={$amap_key}";
    $response = file_get_contents($url);
    if ($response) {
        $data = json_decode($response, true);
        if ($data['status'] == 1 && isset($data['locations'])) {
            $converted = explode(',', $data['locations']);
            return [
                'longitude' => $converted[0],
                'latitude' => $converted[1]
            ];
        }
    }
    return [
        'longitude' => $longitude,
        'latitude' => $latitude
    ];
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>(7Mnáo¡b</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3f37c9;
            --success: #4cc9f0;
            --danger: #f72585;
            --warning: #f8961e;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --border-color: #e9ecef;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1rem;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .header h1 {
            color: var(--primary);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.5rem;
        }
        
        .btn {
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            gap: 0.5rem;
            white-space: nowrap;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #b5179e;
            transform: translateY(-2px);
        }
        
        .btn-success {
            background-color: var(--success);
            color: var(--dark);
        }
        
        .btn-success:hover {
            background-color: #4895ef;
            transform: translateY(-2px);
        }
        
        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }
        
        .btn-outline:hover {
            background-color: rgba(67, 97, 238, 0.1);
        }
        
        .card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            border: 1px solid var(--border-color);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        }
        
        .card-title {
            font-size: 1.25rem;
            margin-top: 0;
            margin-bottom: 1.25rem;
            color: var(--dark);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .form-group {
            margin-bottom: 1.25rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f9f9f9;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            background-color: white;
        }
        
        .table-responsive {
            overflow-x: auto;
            margin-bottom: 1rem;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            overflow: hidden;
            min-width: 600px;
        }
        
        th, td {
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        
        th {
            background-color: var(--primary);
            color: white;
            font-weight: 500;
            position: sticky;
            top: 0;
            white-space: nowrap;
        }
        
        tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }
        
        .no-records {
            text-align: center;
            color: var(--gray);
            padding: 1.5rem;
            font-style: italic;
            background-color: var(--light);
        }
        
        .time-cell {
            font-family: 'Courier New', monospace;
            font-size: 0.95rem;
            color: var(--gray);
            white-space: nowrap;
        }
        
        .ip-cell {
            font-family: 'Courier New', monospace;
            white-space: nowrap;
        }
        
        .badge {
            display: inline-block;
            padding: 0.35rem 0.65rem;
            font-size: 0.75rem;
            font-weight: 500;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
        }
        
        .badge-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .badge-success {
            background-color: var(--success);
            color: var(--dark);
        }
        
        .coordinates {
            font-family: 'Courier New', monospace;
            background-color: var(--light);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            display: inline-block;
            font-size: 0.9rem;
        }
        
        .map-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .map-link:hover {
            text-decoration: underline;
            color: var(--primary-dark);
        }
        
        .refresh-btn {
            margin-bottom: 1.5rem;
            width: 100%;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 10px;
            padding: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0.5rem 0;
            line-height: 1.2;
        }
        
        .stat-label {
            color: var(--gray);
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-top: 1rem;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .alert-success {
            background-color: rgba(76, 201, 240, 0.2);
            color: #2d9cdb;
            border-left: 3px solid var(--success);
        }
        
        .alert-danger {
            background-color: rgba(247, 37, 133, 0.1);
            color: var(--danger);
            border-left: 3px solid var(--danger);
        }
        
        .action-buttons {
            display: flex;
            gap: 0.75rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }
        
        /* 0þ¹h7 - Í”9Û */
        .map-container {
            width: 100%;
            height: 60vh;
            min-height: 300px;
            max-height: 600px;
            margin: 1rem 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
        }
        
        /* 0þ!F9Û */
        .map-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: flex-end;
            padding: 0;
            overflow: hidden;
        }
        
        .map-modal-content {
            background-color: white;
            padding: 1rem;
            border-radius: 10px 10px 0 0;
            width: 100%;
            max-width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.3s ease;
        }
        
        @keyframes slideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        
        .map-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            background-color: white;
            z-index: 10;
        }
        
        .map-modal-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
        }
        
        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--gray);
            padding: 0.5rem;
        }
        
        .close-btn:hover {
            color: var(--dark);
        }
        
        .location-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        
        .detail-item {
            background-color: var(--light);
            padding: 0.75rem;
            border-radius: 8px;
            border-left: 3px solid var(--primary);
        }
        
        .detail-label {
            font-size: 0.75rem;
            color: var(--gray);
            margin-bottom: 0.25rem;
        }
        
        .detail-value {
            font-weight: 500;
            word-break: break-all;
            font-size: 0.9rem;
        }
        
        .text-muted {
            color: var(--gray);
        }
        
        /* Lbï7 */
        @media (min-width: 768px) {
            .container {
                padding: 2rem;
            }
            
            .header h1 {
                font-size: 1.75rem;
            }
            
            .map-modal {
                align-items: center;
            }
            
            .map-modal-content {
                width: 90%;
                max-width: 1000px;
                border-radius: 10px;
                max-height: 90vh;
                animation: fadeIn 0.3s ease;
            }
            
            .map-container {
                height: 400px;
            }
            
            .location-details {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .stats-container {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
            
            .stat-value {
                font-size: 2.25rem;
            }
            
            .stat-label {
                font-size: 0.95rem;
            }
        }
        
        /* 'OU7 */
        @media (min-width: 1200px) {
            .location-details {
                grid-template-columns: repeat(5, 1fr);
            }
        }
    </style>
    <!-- eØ·0þJS API -->
    <script src="https://webapi.amap.com/maps?v=2.0&key=<?php echo $amap_key; ?>"></script>
    <script src="https://webapi.amap.com/ui/1.1/main.js"></script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-map-marker-alt"></i> (7Mnáo</h1>
            <div class="action-buttons">
                <a href="?action=logout" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i>  ú{U
                </a>
                <button class="btn btn-outline" onclick="location.reload()">
                    <i class="fas fa-sync-alt"></i> 7°
                </button>
            </div>
        </div>
        
        <!-- ß¡áo -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-label"><i class="fas fa-database"></i> ;°Up</div>
                <div class="stat-value">
                    <?php
                    $totalRecords = file_exists('user_locations.txt') ? count(file('user_locations.txt')) : 0;
                    echo $totalRecords;
                    ?>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-label"><i class="fas fa-calendar-day"></i> Êå°U</div>
                <div class="stat-value">
                    <?php
                    $todayRecords = 0;
                    if (file_exists('user_locations.txt')) {
                        $lines = file('user_locations.txt');
                        $today = strtotime('today');
                        foreach ($lines as $line) {
                            $info = json_decode(trim($line), true);
                            if ($info && isset($info['time']) && $info['time'] >= $today) {
                                $todayRecords++;
                            }
                        }
                    }
                    echo $todayRecords;
                    ?>
                </div>
            </div>
        </div>

        <!-- û ólQ@¾nhU -->
        <div class="card">
            <h2 class="card-title"><i class="fas fa-link"></i> ¾nólQ@</h2>
            <form method="post">
                <div class="form-group">
                    <label for="redirect_url"><i class="fas fa-globe"></i> ólQ@</label>
                    <input type="url" id="redirect_url" name="redirect_url" 
                           value="<?= htmlspecialchars($current_redirect_url) ?>" 
                           placeholder="https://example.com" 
                           class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> ÝX¾n
                </button>
            </form>
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success_message) ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="card">
            <h2 class="card-title"><i class="fas fa-list"></i> (7Mn°U</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th><i class="fas fa-globe"></i> IP 0@</th>
                            <th><i class="fas fa-map-marker-alt"></i> 0Mn</th>
                            <th><i class="fas fa-location-arrow"></i> Ï¬¦</th>
                            <th><i class="fas fa-clock"></i> °Uöô</th>
                            <th><i class="fas fa-cog"></i> Í\</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (file_exists('user_locations.txt')) {
                            $lines = file('user_locations.txt');
                            if (empty($lines)) {
                                echo '<tr><td colspan="5" class="no-records"><i class="fas fa-inbox"></i> ‚à°U</td></tr>';
                            } else {
                                // ÍlpÄ>: °„°U( 
b
                                $lines = array_reverse($lines);
                                foreach ($lines as $line) {
                                    $info = json_decode(trim($line), true);
                                    if ($info) {
                                        // <öô>:
                                        $time = isset($info['time']) ? date('Y-m-d H:i:s', $info['time']) : '*åöô';
                                        $latitude = isset($info['latitude']) ? $info['latitude'] : '*å';
                                        $longitude = isset($info['longitude']) ? $info['longitude'] : '*å';
                                        $accuracy = isset($info['accuracy']) ? $info['accuracy'] : '*å';
                                        
                                        echo '<tr>
                                                <td class="ip-cell">' . htmlspecialchars($info['ip']) . '</td>
                                                <td>' . htmlspecialchars($info['location']) . '</td>
                                                <td>';
                                        
                                        // >:Ï¬¦áo
                                        if ($latitude != '*å' && $longitude != '*å') {
                                            echo '<span class="coordinates" title="Ï¦¬¦">'.htmlspecialchars($longitude).', '.htmlspecialchars($latitude).'</span>';
                                            if ($accuracy != '*å') {
                                                echo ' <span class="badge badge-primary" title="šM¾¦">±'.htmlspecialchars($accuracy).'m</span>';
                                            }
                                        } else {
                                            echo '<span class="text-muted">àÏ¬¦pn</span>';
                                        }
                                        
                                        echo '</td>
                                                <td class="time-cell">' . $time . '</td>
                                                <td>';
                                        
                                        if ($latitude != '*å' && $longitude != '*å') {
                                            echo '<button class="btn btn-primary btn-sm" onclick="showLocationMap(\''.htmlspecialchars($longitude, ENT_QUOTES).'\', \''.htmlspecialchars($latitude, ENT_QUOTES).'\', \''.htmlspecialchars($accuracy, ENT_QUOTES).'\', \''.htmlspecialchars($info['location'], ENT_QUOTES).'\', \''.htmlspecialchars($info['ip'], ENT_QUOTES).'\', \''.htmlspecialchars($time, ENT_QUOTES).'\')">
                                                    <i class="fas fa-map-marked-alt"></i> å0þ
                                                  </button>';
                                        } else {
                                            echo '<span class="text-muted">àMnpn</span>';
                                        }
                                        
                                        echo '</td>
                                              </tr>';
                                    }
                                }
                            }
                        } else {
                            echo '<tr><td colspan="5" class="no-records"><i class="fas fa-inbox"></i> ‚à°U</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- 0þ!F -->
    <div class="map-modal" id="mapModal">
        <div class="map-modal-content">
            <div class="map-modal-header">
                <div class="map-modal-title">MnæÅ</div>
                <button class="close-btn" onclick="hideMapModal()">&times;</button>
            </div>
            
            <div class="location-details" id="locationDetails">
                <!-- MnæÅÇJavaScript¨kE -->
            </div>
            
            <div class="map-container" id="mapContainer"></div>
        </div>
    </div>
    
    <script>
        // >:0þ!F
        function showLocationMap(longitude, latitude, accuracy, location, ip, time) {
            // kEMnæÅ
            const detailsContainer = document.getElementById('locationDetails');
            detailsContainer.innerHTML = `
                <div class="detail-item">
                    <div class="detail-label">IP0@</div>
                    <div class="detail-value">${ip}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">0Mn</div>
                    <div class="detail-value">${location}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Ï¬¦</div>
                    <div class="detail-value">${longitude}, ${latitude}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">šM¾¦</div>
                    <div class="detail-value">±${accuracy}s</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">°Uöô</div>
                    <div class="detail-value">${time}</div>
                </div>
            `;
            
            // Ë0þ
            const map = new AMap.Map('mapContainer', {
                zoom: 16, // Ë)>§+
                center: [parseFloat(longitude), parseFloat(latitude)], // Ë-Ã¹
                viewMode: '2D' // (2DÆþ
            });
            
            // û °¹
            const marker = new AMap.Marker({
                position: new AMap.LngLat(parseFloat(longitude), parseFloat(latitude)),
                title: location
            });
            map.add(marker);
            
            // ‚œ¾¦áoï(Ø6ïîô
            if (accuracy !== '*å' && !isNaN(accuracy)) {
                const accuracyRadius = parseInt(accuracy);
                const circle = new AMap.Circle({
                    center: new AMap.LngLat(parseFloat(longitude), parseFloat(latitude)),
                    radius: accuracyRadius, // ïîôJ„s	
                    strokeColor: '#4361ee', // ¹Fœr
                    strokeOpacity: 0.8, // ¹F¦
                    strokeWeight: 2, // ¹F½¦
                    fillColor: '#4361ee', // kEœr
                    fillOpacity: 0.2 // kE¦
                });
                map.add(circle);
                
                // t)>§+å>:t*ïîô
                map.setFitView([circle]);
            } else {
                // ¡	¾¦áoêt0°¹
                map.setFitView([marker]);
            }
            
            // >:!F
            document.getElementById('mapModal').style.display = 'flex';
            
            // bubÚ¨û¨ï	
            document.body.style.overflow = 'hidden';
        }
        
        // Ï0þ!F
        function hideMapModal() {
            document.getElementById('mapModal').style.display = 'none';
            // bubÚ¨
            document.body.style.overflow = '';
            //  Á0þž‹M…XÄ
            const mapContainer = document.getElementById('mapContainer');
            mapContainer.innerHTML = '';
        }
        
        // ¹û!FèsíÅPLbï	
        window.onclick = function(event) {
            const modal = document.getElementById('mapModal');
            if (window.innerWidth >= 768 && event.target === modal) {
                hideMapModal();
            }
        }
        
        // Í”tK:ïh<Ú¨
        function setupTableScroll() {
            const tables = document.querySelectorAll('.table-responsive');
            tables.forEach(table => {
                const parent = table.parentElement;
                if (parent.scrollWidth > parent.clientWidth) {
                    table.style.width = '100%';
                    table.style.overflowX = 'auto';
                }
            });
        }
        
        // Ë }Œ—ã'Øöt
        window.addEventListener('load', setupTableScroll);
        window.addEventListener('resize', setupTableScroll);
    </script>
</body>
</html>