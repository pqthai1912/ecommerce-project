@extends('layouts.chat.app')

@section('content')
<div class="layout">
	<!-- Start of Navigation -->
	<div class="navigation">
		<div class="container">
			<div class="inside">
				<div class="nav nav-tab menu">
					<a href="#settings" data-toggle="tab"><button class="btn"><img class="avatar-xl" src="{{asset('img/avatar-female-1.jpg')}}" alt="avatar"></button></a>
					<a href="#discussions" data-toggle="tab" class="active"><i class="material-icons active">chat_bubble_outline</i></a>
					<a href="#notifications" data-toggle="tab" class="f-grow1"><i class="material-icons">notifications_none</i></a>
					<a href="#" data-toggle="tab" title="Trở về trang chủ"><i class="material-icons">dashboard</i></a>
					
					<!-- <a href="#settings" data-toggle="tab"><i class="material-icons">settings</i></a>  onclick="visitPage();"-->
					<a class="btn power" href="#"><i class="material-icons">power_settings_new</i></a>
				</div>
			</div>
		</div>
	</div>
	<!-- End of Navigation -->
	<!-- Start of Sidebar -->
	<div class="sidebar" id="sidebar">
		<div class="container">
			<div class="col-md-12">
				<div class="tab-content">
					<!-- Start of Discussions -->
					<div id="discussions" class="tab-pane fade active show">
						<div class="discussions">
							<h1>Tin nhắn</h1>
							<div class="list-group" id="chats" role="tablist">
								<!-- <a href="#list-chat" class="filterDiscussions all unread single active" id="list-chat-list" data-toggle="list" role="tab">
									<img class="avatar-md" src="img/avatar-female-1.jpg" data-toggle="tooltip" data-placement="top" title="Janette" alt="avatar">
									<div class="status">
										<i class="material-icons online">fiber_manual_record</i>
									</div>
									<div class="new bg-yellow">
										<span>+7</span>
									</div>
									<div class="data">
										<h5>Janette Dalton</h5>
										<span>Mon</span>
										<p>A new feature has been updated to your account. Check it out...</p>
									</div>
								</a>									 -->
								<a href="#list-chat" class="filterDiscussions all read single" id="list-chat-list3" data-toggle="list" role="tab">
									<img class="avatar-md" src="{{ asset('img/avatar-male-2.jpg') }}"  data-toggle="tooltip" data-placement="top" title="Keith" alt="avatar">
									<!-- <div class="status">
										<i class="material-icons online">fiber_manual_record</i>
									</div> -->
									<div class="data">
										<h5>Duy</h5>
										<span>Friday</span>
										<p>Hope you're all ready to tackle this great project. Let's smash some Design & UI!</p>
									</div>
								</a>
								<a href="#list-empty" class="filterDiscussions all read single" id="list-empty-list3" data-toggle="list" role="tab">
									<img class="avatar-md" src="{{ asset('img/avatar-male-3.jpg') }}" data-toggle="tooltip" data-placement="top" title="Harmony" alt="avatar">
									
									
									<div class="data">
										<h5>Kaito</h5>
										<span>Monday</span>
										<p>Let's chat</p>
									</div>
								</a>
							</div>
						</div>
					</div>
					<!-- End of Discussions -->
					<!-- Start of Contacts -->
					<!-- End of Contacts -->
					
					<!-- Start of Notifications -->
					<div id="notifications" class="tab-pane fade">
						<div class="notifications">
							<h1>Thông báo</h1>
							<div class="list-group" id="alerts" role="tablist">
								
								<a href="#" class="filterNotifications all latest notification" data-toggle="list">
									<img class="avatar-md" src="{{ asset('img/avatar-male-2.jpg') }}" data-toggle="tooltip" data-placement="top" title="Janette" alt="avatar">
									
									<div class="data">
										<p>Duy vừa gửi cho bạn 1 tin nhắn</p>
										<span>Dec 28, 2022</span>
									</div>
								</a>
								<a href="#" class="filterNotifications all oldest notification" data-toggle="list">
									<img class="avatar-md" src="{{ asset('img/avatar-male-3.jpg') }}" data-toggle="tooltip" data-placement="top" title="Janette" alt="avatar">
									
									<div class="data">
										<p>Kaito vừa gửi cho bạn 2 tin nhắn</p>
										<span>Dec 27, 2022</span>
									</div>
								</a>
							</div>
						</div>
					</div>
					<!-- End of Notifications -->
					<!-- Start of Settings -->
					<div class="tab-pane fade" id="settings">			
						<div class="settings">
							<div class="profile">
								<img class="avatar-xl" src="{{ asset('img/avatar-female-1.jpg') }}" alt="avatar">
								<h1><a href="#">Albedo</a></h1>
								<span>Role: Khách hàng</span>
							</div>
							<div class="categories" id="accordionSettings">
								<!-- Start of My Account -->
								<div class="category">
									<a href="#" class="title collapsed" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
										<i class="material-icons md-30 online">person_outline</i>
										<div class="data">
											<h5>My Account</h5>
											<p>Đi đến thông tin chi tiết của tài khoản</p>
										</div>
										<i class="material-icons">keyboard_arrow_right</i>
									</a>
									
								</div>
								<div class="category">
									<a href="#" class="title collapsed" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
										<i class="material-icons md-30 online">local_mall</i>
										<div class="data">
											<h5>Trang chủ</h5>
											<p>Đi đến trang mua sắm</p>
										</div>
										<i class="material-icons">keyboard_arrow_right</i>
									</a>
									
								</div>
								<!-- End of My Account -->
								<!-- Start of Chat History -->
								
								<!-- End of Chat History -->

								<!-- Start of Language -->

								<!-- End of Privacy & Safety -->
								<!-- Start of Logout -->
								<div class="category">
									<a href="sign-in.html" class="title collapsed">
										<i class="material-icons md-30 online">power_settings_new</i>
										<div class="data">
											<h5>Power Off</h5>
											<p>Log out of your account</p>
										</div>
										<i class="material-icons">keyboard_arrow_right</i>
									</a>
								</div>
								<!-- End of Logout -->
							</div>
						</div>
					</div>
					<!-- End of Settings -->
				</div>
			</div>
		</div>
	</div>
	<!-- End of Sidebar -->
	<div class="main">
		<div class="tab-content" id="nav-tabContent">
			<!-- Start of Babble -->
			<div class="babble tab-pane fade active show" id="list-chat" role="tabpanel" aria-labelledby="list-chat-list">
				<!-- Start of Chat -->
				<div class="chat" id="chat1">
					<div class="top">
						<div class="container">
							<div class="col-md-12">
								<div class="inside">
									<a href="#"><img class="avatar-md" src="{{ asset('img/avatar-male-2.jpg') }}" data-toggle="tooltip" data-placement="top" title="Duy" alt="avatar"></a>
									<div class="status">
										<i class="material-icons online">fiber_manual_record</i>
									</div>
									<div class="data">
										<h5><a href="#">Duy</a></h5>
										<span>Đang hoạt động - Admin</span>
									</div>
									<!-- <button class="btn connect d-md-block d-none" name="1"><i class="material-icons md-30">phone_in_talk</i></button>
									<button class="btn connect d-md-block d-none" name="1"><i class="material-icons md-36">videocam</i></button>
									<button class="btn d-md-block d-none"><i class="material-icons md-30">info</i></button> -->
									<div class="dropdown">
										<button class="btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="material-icons md-30">more_vert</i></button>
										<div class="dropdown-menu dropdown-menu-right">
											<!-- <button class="dropdown-item connect" name="1"><i class="material-icons">phone_in_talk</i>Voice Call</button>
											<button class="dropdown-item connect" name="1"><i class="material-icons">videocam</i>Video Call</button>
											<hr>
											<button class="dropdown-item"><i class="material-icons">clear</i>Clear History</button> -->
											<button class="dropdown-item"><i class="material-icons">block</i>Block Contact</button>
											<button class="dropdown-item"><i class="material-icons">delete</i>Delete Contact</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="content" id="content">
						<div class="container">
							<div class="col-md-12">
								<div class="date">
									<hr>
									<span>28/12/2022</span>
									<hr>
								</div>
								
								<div class="message me">
									<div class="text-main">
										<div class="text-group me">
											<div class="text me">
												<p>Nooo way</p>
											</div>
										</div>
										<div class="text-group me">
											<div class="text me">
												<p>This is DA2</p>
											</div>
										</div>
										<span>10:21 PM</span>
									</div>
								</div>
								<div class="message">
									<img class="avatar-md" src="{{ asset('img/avatar-male-2.jpg') }}" data-toggle="tooltip" data-placement="top" title="Keith" alt="avatar">
									<div class="text-main">
										<div class="text-group">
											<div class="text">
												<p>Don't worry, u will get 7 and I get 9</p>
											</div>
										</div>
										<span>11:07 PM</span>
									</div>
								</div>
								<div class="date">
									<hr>
									<span>Today</span>
									<hr>
								</div>
								<div class="message me">
									<div class="text-main">
										<div class="text-group me">
											<div class="text me">
												<p>Let's me see the report</p>
											</div>
										</div>
										<span>10:21 PM</span>
									</div>
								</div>
								<div class="message">
									<img class="avatar-md" src="{{ asset('img/avatar-male-2.jpg') }}" data-toggle="tooltip" data-placement="top" title="Keith" alt="avatar">
									<div class="text-main">
										<div class="text-group">
											<div class="text">
												<div class="attachment">
													<button class="btn attach"><i class="material-icons md-18">insert_drive_file</i></button>
													<div class="file">
														<h5><a href="#">CNTT2.pdf</a></h5>
														<span>8.5 MB</span>
													</div>
												</div>
											</div>
										</div>
										<span>11:07 PM</span>
									</div>
								</div>
								<div class="message me">
									<div class="text-main">
										<div class="text-group me">
											<div class="text me">
												<p>Hope you're all ready to tackle this great project. Let's smash some Design & UI!</p>
											</div>
										</div>
										<span><i class="material-icons">check</i>10:21 PM</span>
									</div>
								</div>
								<div class="message">
									<img class="avatar-md" src="{{ asset('img/avatar-male-2.jpg') }}" data-toggle="tooltip" data-placement="top" title="Keith" alt="avatar">
									<div class="text-main">
										<div class="text-group">
											<div class="text typing">
												<div class="wave">
													<span class="dot"></span>
													<span class="dot"></span>
													<span class="dot"></span>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="container">
						<div class="col-md-12">
							<div class="bottom">
								<form class="position-relative w-100">
									<textarea class="form-control" placeholder="Nhập tin nhắn..." rows="1"></textarea>
									<button type="submit" class="btn send"><i class="material-icons">send</i></button>
								</form>
								<label>
									<input type="file">
									<span class="btn attach d-sm-block d-none"><i class="material-icons">attach_file</i></span>
								</label> 
							</div>
						</div>
					</div>
				</div>
				<!-- End of Chat -->
			</div>
			<!-- End of Babble -->
			<!-- Start of Babble -->
			<div class="babble tab-pane fade" id="list-empty" role="tabpanel" aria-labelledby="list-empty-list">
				<!-- Start of Chat -->
				<div class="chat" id="chat2">
					<div class="top">
						<div class="container">
							<div class="col-md-12">
								<div class="inside">
									<a href="#"><img class="avatar-md" src="{{ asset('img/avatar-male-3.jpg') }}" data-toggle="tooltip" data-placement="top" title="Kaito" alt="avatar"></a>
									<div class="status">
										<i class="material-icons offline">fiber_manual_record</i>
									</div>
									<div class="data">
										<h5><a href="#">Kaito</a></h5>
										<span>Ngoại tuyến - Seller</span>
									</div>
									<!-- <button class="btn connect d-md-block d-none" name="2"><i class="material-icons md-30">phone_in_talk</i></button>
									<button class="btn connect d-md-block d-none" name="2"><i class="material-icons md-36">videocam</i></button>
									<button class="btn d-md-block d-none"><i class="material-icons md-30">info</i></button> -->
									<div class="dropdown">
										<button class="btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="material-icons md-30">more_vert</i></button>
										<div class="dropdown-menu dropdown-menu-right">
											<!-- <button class="dropdown-item connect" name="2"><i class="material-icons">phone_in_talk</i>Voice Call</button>
											<button class="dropdown-item connect" name="2"><i class="material-icons">videocam</i>Video Call</button>
											<hr>
											<button class="dropdown-item"><i class="material-icons">clear</i>Clear History</button> -->
											<button class="dropdown-item"><i class="material-icons">block</i>Block Contact</button>
											<button class="dropdown-item"><i class="material-icons">delete</i>Delete Contact</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="content empty">
						<div class="container">
							<div class="col-md-12">
								<div class="no-messages">
									<i class="material-icons md-48">forum</i>
									<p>Seems people are shy to start the chat. Break the ice send the first message.</p>
								</div>
							</div>
						</div>
					</div>
					<div class="container">
						<div class="col-md-12">
							<div class="bottom">
								<form class="position-relative w-100">
									<textarea class="form-control" placeholder="Nhập tin nhắn..." rows="1"></textarea>
									
									<button type="submit" class="btn send"><i class="material-icons">send</i></button>
								</form>
								<label>
									<input type="file">
									<span class="btn attach d-sm-block d-none"><i class="material-icons">attach_file</i></span>
								</label> 
							</div>
						</div>
					</div>
				</div>
				<!-- End of Chat -->
				
			</div>
			<!-- End of Babble -->
		</div>
	</div>
</div> <!-- Layout -->