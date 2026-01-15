 <?php include "header.php"; ?>
<main class="main-content">
    <?php 
    $stmt=$pdo->prepare("UPDATE message SET is_read = 'read'");
                            $stmt->execute();
    ?>
 <div class="messages-container">
 <div class="table-wrapper" style="margin-top: 30px;">
                    <table class="messages-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                               
                                <th>message</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt=$pdo->prepare("SELECT * FROM message ORDER BY id desc");
                            $stmt->execute();
                            $messages = $stmt->fetch(PDO::FETCH_ASSOC);

                            if($messages){
                        
                            # code...
                       
                            ?>
                            
                            <tr>
                                <td class="unread-indicator"><?php echo $messages['name'] ?></td>
                                <td><?php echo $messages['message'] ?></td>
                            </tr>
                           <?php
                             
                            }

                            ?>
                        </tbody>
                    </table>
                </div>
                    
            </div>
        </main>