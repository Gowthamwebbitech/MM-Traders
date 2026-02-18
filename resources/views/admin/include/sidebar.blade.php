        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="dlabnav">
            <div class="dlabnav-scroll">
				<ul class="metismenu" id="menu">

                    <li><a href="{{ route('admin.dashboard') }}" class="" aria-expanded="false">
							<i class="fas fa-home"></i>
							<span class="nav-text">Dashboard</span>
						</a>
					</li>
					
					<li><a href="{{ route('admin.users') }}" class="" aria-expanded="false">
							<i class="fas fa-users"></i>
							<span class="nav-text">Users</span>
						</a>
					</li>
					
					<li><a class="has-arrow " href="#productMenu" data-bs-toggle="collapse" aria-expanded="false">
						<i class="fab fa-product-hunt"></i>
							<span class="nav-text">Product</span>
						</a>
                        <ul class"collapse" id="productMenu">
                            <li><a href="{{ route('admin.product') }}">All Product</a></li>
                            <li><a href="{{ route('admin.product.add') }}">Add New Product</a></li>
                            <li><a href="{{ route('admin.product.category') }}">Category</a></li>
							<li><a href="{{ route('admin.product.subcategory') }}">SubCategory</a></li>
							<!-- <li><a href="{{ route('admin.color') }}">Color</a></li>
							<li><a href="{{ route('admin.size') }}">Size</a></li> -->
                        </ul>
                    </li>
					
					
                    <li><a href="{{ route('admin.order.list') }}" class="" aria-expanded="false">
							<i class="fas fa-file-invoice"></i>
							<span class="nav-text">Orders</span>
						</a>
					</li>
                    
                    <li><a href="{{ route('admin.coupon_code') }}" class="" aria-expanded="false">
							<i class="fas fa-info-circle"></i>
							<span class="nav-text">Coupon Code</span>
						</a>
					</li>
                    
                    
					<li><a class="has-arrow " href="#setup" data-bs-toggle="collapse" aria-expanded="false">
						<i class="fas fa-globe"></i>
							<span class="nav-text">Website setup</span>
						</a>
                        <ul class"collapse" id="setup">
							<li><a href="{{ route('admin.banner.show') }}">Banner Image</a></li>
                          
                        </ul>
                    </li>
                    
                    <li><a href="{{ route('admin.profile') }}" class="" aria-expanded="false">
							<i class="fas fa-house-user"></i>
							<span class="nav-text">Admin Profile</span>
						</a>
					</li>
                    
                    <li><a href="{{ route('password.change') }}" class="" aria-expanded="false">
							<i class="fas fa-key"></i>
							<span class="nav-text">Change password</span>
						</a>
					</li>
                    
                    

                </ul>
				
	
			</div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->