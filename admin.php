  <?php include "header.php"; ?>
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <h1 class="page-title">Message Dashboard</h1>
                <div class="user-profile">
                    <span>Welcome, Htoo Htet Kyaw</span>
                    <div class="user-avatar">HHK</div>
                </div>
            </div>
             <?php    $stmt=$pdo->prepare("SELECT * FROM message ORDER BY id desc");
                            $stmt->execute();
                            $messages = $stmt->fetchAll();
                            ?>
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-value"><?php echo count($messages) ?></div>
                    <div class="stat-label">Total Messages</div>
                </div>
                
                <div class="stat-card">
                    <?php    $stmt=$pdo->prepare("SELECT * FROM message WHERE is_read = 'unread'");
                            $stmt->execute();
                            $un_messages = $stmt->fetchAll();
                            ?>
                    <div class="stat-icon danger">
                        <i class="fas fa-envelope-open-text"></i>
                    </div>
                    <div class="stat-value"><?php echo count($un_messages) ?></div>
                    <div class="stat-label">Unread Messages</div>
                </div>
                
                <div class="stat-card">
                       <?php    $stmt=$pdo->prepare("SELECT * FROM message WHERE is_read ='read'");
                            $stmt->execute();
                            $R_messages = $stmt->fetchAll();
                            ?>
                    <div class="stat-icon success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value"><?php echo count($R_messages) ?></div>
                    <div class="stat-label">Read Messages</div>
                </div>
                
               
            </div>

            <!-- Messages Section -->
            <div class="messages-container">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-inbox"></i>
                        Recent Messages
                    </h2>
                    <button class="btn-action tooltip-custom" data-tooltip="Refresh">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>

                <!-- Search and Filter -->
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Search messages...">
                </div>

                <div class="filter-buttons">
                    <button class="filter-btn active">All</button>
                    <button class="filter-btn">Unread</button>
                    <button class="filter-btn">Read</button>
                    <button class="filter-btn">Important</button>
                </div>

                <!-- Messages List -->
                <div class="messages-list">
                    <!-- Message 1 - Unread -->
                    <div class="message-preview">
                        <div class="message-header">
                            <div>
                                <div class="message-sender unread-indicator">John Doe</div>
                                <div class="message-subject">Project Inquiry</div>
                            </div>
                            <div class="message-time">2 hours ago</div>
                        </div>
                        <div class="message-excerpt">
                            I'm interested in discussing a potential project with you. I have a startup idea that requires a robust backend system...
                        </div>
                        <div class="action-buttons" style="margin-top: 15px;">
                            <button class="btn-action tooltip-custom" data-tooltip="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action tooltip-custom" data-tooltip="Reply">
                                <i class="fas fa-reply"></i>
                            </button>
                            <button class="btn-action tooltip-custom" data-tooltip="Archive">
                                <i class="fas fa-archive"></i>
                            </button>
                            <button class="btn-action delete tooltip-custom" data-tooltip="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Message 2 - Unread -->
                


                <!-- Messages Table -->
             
            </div>
        </main>
    </div>

    <!-- Minimal JavaScript for interactions -->
    <script>
        
    </script>
</body>
</html>