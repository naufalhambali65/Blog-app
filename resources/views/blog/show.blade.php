@extends('blog.layouts.main')
@section('container')
    <div style="height: 1px; background-color: #ccc; margin: 0;"></div>
    <section class="u-align-center u-clearfix u-section-1" id="block-1">
        <div class="u-clearfix u-sheet u-valign-middle-md u-valign-middle-sm u-valign-middle-xs u-sheet-1">
            <!--post_details--><!--post_details_options_json--><!--{"source":""}--><!--/post_details_options_json--><!--blog_post-->
            <div class="u-container-style u-expanded-width u-post-details u-post-details-1">
                <div class="u-container-layout u-valign-middle u-container-layout-1"><!--blog_post_image-->
                    <img alt="" class="u-blog-control u-expanded-width u-image u-image-default u-image-1"
                        src="{{ asset('storage/' . $post->image) }}"><!--/blog_post_image--><!--blog_post_header-->
                    <h2 class="u-blog-control u-text u-text-1">{{ $post->title }}</h2>
                    <!--/blog_post_header--><!--blog_post_metadata-->
                    <div class="u-blog-control u-metadata u-metadata-1"><!--blog_post_metadata_date-->
                        <span class="u-meta-date u-meta-icon">
                            {{ $post->created_at->format('d M Y') }}
                        </span><!--/blog_post_metadata_date--><!--blog_post_metadata_category-->
                        <span class="u-meta-category u-meta-icon"><a
                                href="/blog?category={{ $post->category->slug }}">{{ $post->category->name }}</a></span><!--/blog_post_metadata_category--><!--blog_post_metadata_comments-->
                        <span class="u-meta-comments u-meta-icon"><!--blog_post_metadata_comments_content-->By
                            {{ $post->author->name }}<!--/blog_post_metadata_comments_content--></span><!--/blog_post_metadata_comments-->
                    </div><!--/blog_post_metadata--><!--blog_post_content-->
                    <div class="u-align-justify u-blog-control u-post-content u-text u-text-2 fr-view">
                        <p>
                            <meta name="viewport" content="width=device-width, initial-scale=1.0">
                            <meta charset="utf-8">
                            <meta name="keywords" content="">
                            <meta name="description" content="">
                            <title></title>
                            <link rel="stylesheet" href="/homepage_assets/css/nicepage.css" media="screen"
                                class="u-static-style">
                            <link rel="stylesheet" href="/homepage_assets/css/nicepage.css" media="screen">
                            <script class="u-script" type="text/javascript" src="//capp.nicepage.com/assets/jquery-1.9.1.min.js" defer=""></script>
                            <script class="u-script" type="text/javascript"
                                src="//capp.nicepage.com/348ef0a8bd0bf20755c451ebd7f987200c1d9a66/nicepage.js" defer=""></script>
                        </p>
                        <section class="u-clearfix u-valign-top u-block-2ce2-1" custom-posts-hash="T"
                            data-section-properties="{&quot;margin&quot;:&quot;none&quot;,&quot;stretch&quot;:true}"
                            data-id="2ce2"
                            data-posts-content="[{'images':[],'maps':[],'videos':[],'icons':[],'textWidth':'','textHeight':'','id':1,'headingProp':'h3','textProp':'text'}]"
                            id="sec-92ef" style="min-height: 500px">
                            <div class="fr-view u-clearfix u-rich-text u-text u-block-2ce2-4"
                                style="padding-left: 20px; padding-right: 20px">
                                <p>{!! $post->body !!}</p>
                            </div>
                            <style data-mode="XL">
                                @media (min-width: 1200px) {
                                    .u-block-2ce2-1 {
                                        min-height: 500px;
                                    }

                                    .u-block-2ce2-4 {
                                        padding-left: 20px;
                                        padding-right: 20px;
                                    }
                                }
                            </style>
                            <style data-mode="LG">
                                @media (max-width: 1199px) and (min-width: 992px) {
                                    .u-block-2ce2-1 {
                                        min-height: 500px;
                                    }

                                    .u-block-2ce2-4 {
                                        padding-left: 20px;
                                        padding-right: 20px;
                                    }
                                }
                            </style>
                            <style data-mode="MD">
                                @media (max-width: 991px) and (min-width: 768px) {
                                    .u-block-2ce2-1 {
                                        min-height: 500px;
                                    }

                                    .u-block-2ce2-4 {
                                        padding-left: 20px;
                                        padding-right: 20px;
                                    }
                                }
                            </style>
                            <style data-mode="SM">
                                @media (max-width: 767px) and (min-width: 576px) {
                                    .u-block-2ce2-1 {
                                        min-height: 500px;
                                    }

                                    .u-block-2ce2-4 {
                                        padding-left: 20px;
                                        padding-right: 20px;
                                        margin-top: 60px;
                                        margin-bottom: 60px;
                                    }
                                }
                            </style>
                            <style data-mode="XS">
                                @media (max-width: 575px) {
                                    .u-block-2ce2-1 {
                                        min-height: 500px;
                                    }

                                    .u-block-2ce2-4 {
                                        padding-left: 20px;
                                        padding-right: 20px;
                                        margin-top: 60px;
                                        margin-bottom: 60px;
                                    }
                                }
                            </style>
                        </section>
                        <p></p>
                    </div><!--/blog_post_content-->
                </div>
            </div><!--/blog_post--><!--/post_details-->
        </div>
    </section>
@endsection
