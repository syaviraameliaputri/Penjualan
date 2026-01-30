<?php
    include 'header.php';
?>

<div class="container">
	<br><br><br>
	<div class="col-md-5 col-md-offset-3">
		<div class="panel">
			<div class="panel-heading">
				<h4>Edit Pelanggan</h4>
			</div>
		    <div class="panel-body">
		    	<?php
			        include '../koneksi.php';
			        $id = $_GET['id'];
			        $data = mysqli_query($koneksi,"select * from user where user_id='$id'");
			        while ($d=mysqli_fetch_array($data)) {
			    ?>
			        <form method="post" action="user_update.php">
			    	     <div class="form-group">
			    		     <label>ID</label>
                             <input type="text" name="id" class="form-control" value="<?php echo $d['user_id']; ?>" readonly>
			    	     </div>
                         <div class="form-group">
                             <label>Name</label> 
                             <input type="text" name="username" class="form-control" value="<?php echo $d['username']; ?>">
                         </div>
                         <div class="form-group">
                    	     <label>User Nama</label>
                    	     <input type="text" name="user_nama" class="form-control" value="<?php echo $d['user_nama']; ?>">
                    	 </div>
                          <div class="form-group">
			    		     <label>Password</label>
			    		     <input type="number" name="password" class="form-control" value="<?php echo $d['password']; ?>">
			    	     </div>
                         <div class="form-group">
                            <label>Status</label>
                            <input type="number" name="user_status" class="form-control" value="<?php echo $d['user_status']; ?>">
                         </div>
                         <br>
                         <input type="submit" class="btn btn-primary" value="Simpan">
                    </form>
                <?php
                    }
                ?>
		    </div>
		</div>
	</div>
</div>