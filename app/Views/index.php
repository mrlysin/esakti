<body>

	<!-- =========== Hero Section Start =========== -->
	<!-- <section class="py-44 relative bg-amber-500/5">
		<div class=" hero-with-shapes">
			<div class="shape1"></div>
			<div class="shape2"></div>
			<div class="shape3"></div>

			<div class="container">
				<div>
					<div class="bg-amber-500/10 py-2 px-4 inline-block rounded-md mb-6" data-aos="fade-right" data-aos-duration="1000">
						<a href="#">
							<div class="flex items-center gap-2">
								<div class="inline-block px-2 text-sm text-white rounded-full bg-orange-500">Baru!</div>
								<div class="font-medium">Rekap surat Srikandi</div>
							</div>
						</a>
					</div>
					<h1 class="md:text-5xl text-3xl text-gray-700 font-medium my-5">Dashboard Srikandi Kabupaten <span class="relative after:bg-amber-200 md:after:h-6 after:h-4 after:w-full after:inset-x-0 after:bottom-0 after:absolute after:-z-10">Kendal</span></h1>
					<p class="w-3/4 text-lg font-medium mt-6 mb-20 text-slate-600">Dengan menggunakan Dashboard Srikandi, Anda dapat meningkatkan efisiensi, transparansi, dan akurasi dalam pengelolaan jumlah surat menyurat, menjadikan administrasi lebih teratur dan dapat diandalkan.</p>
					<div class="flex flex-wrap items-center gap-5">
						<a href="#fitur" class="py-3 px-6 rounded border border-black text-white bg-black hover:shadow-lg hover:shadow-black/50 focus:outline focus:outline-black/50 transition-all duration-500"><i class="fa-solid fa-arrow-down me-2"></i> Jumlah Surat</a>
						<a href="https://srikandi.arsip.go.id" target="_blank" class="py-3 px-6 rounded border border-black hover:border-black hover:bg-black hover:text-white hover:shadow-lg hover:shadow-black/50 focus:outline focus:outline-black/50 transition-all duration-500">Srikandi</a>
					</div>
				</div>
			</div>
		</div>
	</section> -->

	<!-- =========== Hero Section Start =========== -->
	<section class="pt-40 bg-primary/5 relative overflow-hidden">
		<div class="container">
			<div class="grid lg:grid-cols-2 grid-cols-1 gap-10 items-center">
				<div>
					<h1 class="md:text-5xl/tight text-3xl font-semibold mb-7">Cara
						<span class="relative after:bg-green-200 md:after:h-6 after:h-4 after:w-full after:inset-x-0 after:bottom-0 after:absolute after:-z-10">Efisien</span>
						untuk Mengelola dan Lacak <i class="fa-solid fa-arrow-right"></i> <span class="typewrite" data-period="2000" data-type='[ "Surat Masuk", "Nota dinas Bupati", "SK Bupati", "Perbup/Perda"]'> <span class="wrap"></span> </span>
					</h1>
					<p class="text-slate-500 leading-7">Mudah digunakan untuk mengelola dan melacak surat, mendukung transparansi dan akuntabilitas Surat Bupati.</p>

				</div>

				<div class="2xl:w-[130%] relative ms-20">
					<div>
						<img src="<?= base_url('public/assets/images/photos/front-bupati3.png') ?>" style="width: 100%; height: auto;">
					</div>
					<div class="hidden sm:block">
						<div class="after:w-32 after:h-32 after:absolute after:-bottom-10 after:-start-12 after:-z-10 after:bg-[url('../images/pattern/dot2.svg')]"></div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section id="fitur">
		<div class="py-10">
			<div class="container" data-aos="fade-up">
				<div class="text-center">
					<span class="text-sm bg-primary/10 text-primary rounded-full px-3 py-1">Statistik</span>
					<h1 class="text-3xl/tight font-medium mt-3">Rekap Surat Bupati</h1>
				</div>

				<div class="mt-14">
					<div class="grid xl:grid-cols-4 sm:grid-cols-1 text-center gap-10 lg:gap-6">
						<div>
							<span class="text-3xl"><?= $jumlah['surat_masuk'] ?></span>
							<h1 class="mt-3 mb-1">Surat Masuk Bupati</h1>
							<p class="text-gray-500"><?= Tgl_Indo($jumlah['terakhir_masuk']) ?></p>
						</div>
						<div>
							<span class="text-3xl"><?= $jumlah['nota_dinas'] ?></span>
							<h1 class="mt-3 mb-1">Nota Dinas Bupati</h1>
							<p class="text-gray-500"><?= Tgl_Indo($jumlah['terakhir_nota_dinas']) ?></p>
						</div>
						<div>
							<span class="text-3xl"><?= $jumlah['sk'] ?></span>
							<h1 class="mt-3 mb-1">SK Bupati</h1>
							<p class="text-gray-500"><?= Tgl_Indo($jumlah['terakhir_sk']) ?></p>
						</div>
						<div>
							<span class="text-3xl"><?= $jumlah['perbup'] ?></span>
							<h1 class="mt-3 mb-1">Perbup / Perda</h1>
							<p class="text-gray-500"><?= Tgl_Indo($jumlah['terakhir_perbup']) ?></p>
						</div>

					</div>
				</div>

				<div class="mt-14">
					<div class="grid xl:grid-cols-4 sm:grid-cols-1 text-center gap-10 lg:gap-6">
						<div>
							<span class="text-3xl"><?= $jumlah['proposal'] ?></span>
							<h1 class="mt-3 mb-1">Proposal</h1>
							<p class="text-gray-500"><?= Tgl_Indo($jumlah['terakhir_proposal']) ?></p>
						</div>
						<div>
							<span class="text-3xl"><?= $jumlah['surat_undangan'] ?></span>
							<h1 class="mt-3 mb-1">Undangan</h1>
							<p class="text-gray-500"><?= Tgl_Indo($jumlah['terakhir_surat_undangan']) ?></p>
						</div>
						<div>
							<span class="text-3xl"><?= $jumlah['surat_keluar'] ?></span>
							<h1 class="mt-3 mb-1">Surat Keluar</h1>
							<p class="text-gray-500"><?= Tgl_Indo($jumlah['terakhir_surat_keluar']) ?></p>
						</div>
						<div>
							<span class="text-3xl"><?= $jumlah['kerjasama'] ?></span>
							<h1 class="mt-3 mb-1">Naskah Kerjasama</h1>
							<p class="text-gray-500"><?= Tgl_Indo($jumlah['terakhir_kerjasama']) ?></p>
						</div>

					</div>
				</div>

			</div>
		</div>

	</section>

	<!-- =========== faq Section end =========== -->
	<button data-toggle="back-to-top" class="fixed text-sm rounded-full z-10 bottom-5 end-5 h-9 w-9 text-center bg-primary/20 text-primary flex justify-center items-center">
		<i class="fa-solid fa-arrow-up text-base"></i>
	</button>


</body>

</html>