 <?php include "header.php"; ?>
<main class="main-content">
 <div class="messages-container">
 <div class="table-wrapper" style="margin-top: 30px;">
                    <table class="messages-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>message</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt=$pdo->prepare("SELECT * FROM message ORDER BY id desc");
                            $stmt->execute();
                            $messages = $stmt->fetchAll();

                            if($messages){
                        foreach ($messages as  $value) {
                            # code...
                       
                            ?>
                            
                            <tr>
                                <td class="unread-indicator"><?php echo $value['name'] ?></td>
                                <td><?php echo $value['email'] ?></td>
                                <td><?php echo $value['acc'] ?></td>
                                <td><?php echo $value['message'] ?></td>
                                <td><?php echo date('Y-m-d H:i' , strtotime( $value['date'] )) ?></td>
                                <td><span class="status-badge unread"><?php echo $value['is_read'] ?></span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button onclick="window.location.href='view.php?id=<?php echo $value['id'] ?>'" class="btn-action tooltip-custom" data-tooltip="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="window.location.href='delete.php?id=<?php echo $value['id'] ?>'" class="btn-action delete tooltip-custom" data-tooltip="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                           <?php
                             }
                            }

                            ?>
                        </tbody>
                    </table>
                </div>
                    
            </div>
        </main>