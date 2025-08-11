<!DOCTYPE html>
<html style="font-size: 16px;" lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="utf-8">
    <meta name="keywords"
        content="All Blogs, Our latest blogs!, Irregular Meals, Night Shifts, and Metabolic Harms, Morning Calories vs. Evening Calories, What Should We Eat?, Obesity and a Toxic Food Environment">
    <meta name="description" content="">
    <title>Blog</title>
    <link rel="stylesheet" href="/homepage_assets/css/nicepage.css" media="screen">
    @if (request()->is('blog/*'))
        <link rel="stylesheet" href="/homepage_assets/css/Post-Template.css" media="screen">
    @elseif (request()->is('/'))
        <link rel="stylesheet" href="/homepage_assets/css/Blog.css" media="screen">
    @elseif (request()->is('blog'))
        <link rel="stylesheet" href="/homepage_assets/css/Blog-Template.css" media="screen">
    @endif
    <script class="u-script" type="text/javascript" src="/homepage_assets/js/jquery.js" defer=""></script>
    <script class="u-script" type="text/javascript" src="/homepage_assets/js/nicepage.js" defer=""></script>
    <meta name="generator" content="Nicepage 7.10.10, nicepage.com">
    <link id="u-theme-google-font" rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Montserrat:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i|Open+Sans:300,300i,400,400i,500,500i,600,600i,700,700i,800,800i">
    <script type="application/ld+json">{
		"@context": "http://schema.org",
		"@type": "Organization",
		"name": "",
		"logo": "/homepage_assets/images/logo-nutrition-2.png",
		"sameAs": [
				"https://facebook.com/name",
				"https://twitter.com/name",
				"https://instagram.com/name",
				"https://facebook.com/name",
				"https://twitter.com/name",
				"https://instagram.com/name"
		]
}</script>
    <meta name="theme-color" content="#658161">
    <meta name="twitter:site" content="@">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Blog">
    <meta name="twitter:description" content="">
    <meta property="og:title" content="Blog">
    <meta property="og:type" content="website">
    <meta name="referrer" content="origin">
    <meta data-intl-tel-input-cdn-path="intlTelInput/">
</head>

<body data-path-to-root="./" data-include-products="false" class="u-body u-xl-mode" data-lang="en">
    @include('blog.layouts.header')
    @yield('container')
    @include('blog.layouts.footer')
    <section class="u-backlink u-clearfix u-grey-80"></section>
    @yield('js')
</body>

</html>
