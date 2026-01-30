<?php include 'header.php'; ?>

<div class="container">
	<br/>
	<br/>
	<br/>
	<div class="col-md-5 col-md-offset-3">
	    <div class="panel">
	    	<div class="panel-heading">
	    		<h4>Tambah User Baru</h4>
	    	</div>
	    	<div class="panel-body">
	    		
	    		<form method="post" action="user_aksi.php">
	    			<div class="form-group">
	    				<label>ID</label>
	    				<input type="number" class="form-control" name="id" placeholder="Masukkan id ..">
	    			</div>

	    			<div class="form-group">
	    				<label>Usernama</label>
	    				<input type="text" class="form-control" name="username" placeholder="Masukkan username ..">
	    			</div>

                    <div class="form-group">
	    				<label>Password</label>
	    				<input type="text" class="form-control" name="password" placeholder="Masukkan password ..">
	    			</div>

                    <div class="form-group">
	    				<label>User Nama</label>
	    				<input type="text" class="form-control" name="user nama" placeholder="Masukkan user nama ..">
	    			</div>

                    <div class="form-group">
	    				<label>Status</label>
	    				<input type="number" class="form-control" name="status" placeholder="Masukkan status ..">
	    			</div>

	    			<br>

	    			<input type="submit" class="btn btn-primary" value="Simpan"> 
	    		</form>
	    	</div>
	    </div>
	 </div>

</div>

<?php include 'footer.php'; ?>