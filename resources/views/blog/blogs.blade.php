@extends('blog.layouts.main')
@section('container')
    <div style="height: 1px; background-color: #ccc; margin: 0;"></div>
    <section class="u-clearfix u-section-1" id="block-1">
        <div class="u-clearfix u-sheet u-valign-middle u-sheet-1">
            <h2 style="text-align: center; margin-bottom: 0px !important;" data-animation-name="customAnimationIn"
                data-animation-duration="1500" data-animation-delay="500">
                @if (request('category'))
                    {{ $category }}
                @else
                    All blogs!
                @endif
            </h2>
            <!--blog--><!--blog_options_json--><!--{"type":"Recent","source":"","tags":"","count":""}--><!--/blog_options_json-->
            <div class="u-blog u-expanded-width u-repeater u-repeater-1" data-blog-id="blog-1"
                style="margin-top: 10px !important;"><!--blog_post-->
                @foreach ($posts as $post)
                    <div class="u-blog-post u-container-style u-repeater-item u-white u-repeater-item-1">
                        <div class="u-container-layout u-similar-container u-valign-top u-container-layout-1">
                            <!--blog_post_header-->
                            <h4 class="u-blog-control u-text u-text-1">
                                <a class="u-post-header-link" href="/blog/{{ $post->slug }}">{{ $post->title }}</a>
                            </h4><!--/blog_post_header--><!--blog_post_image-->
                            <img alt="" class="u-blog-control u-expanded-width u-image u-image-default u-image-1"
                                src="{{ asset('storage/' . $post->image) }}"
                                data-href="/blog/{{ $post->slug }}"><!--/blog_post_image--><!--blog_post_content-->
                            <div class="u-blog-control u-metadata u-metadata-1"><!--blog_post_metadata_date-->
                                <span class="u-meta-date u-meta-icon">
                                    {{ $post->created_at->format('d M Y') }}
                                </span><!--/blog_post_metadata_date--><!--blog_post_metadata_category-->
                                <span class="u-meta-category u-meta-icon"><a
                                        href="/blog?category={{ $post->category->slug }}">{{ $post->category->name }}</a></span><!--/blog_post_metadata_category--><!--blog_post_metadata_comments-->
                                <span class="u-meta-comments u-meta-icon"><!--blog_post_metadata_comments_content-->
                                    By
                                    {{ $post->author->name }}<!--/blog_post_metadata_comments_content--></span><!--/blog_post_metadata_comments-->
                                <div class="u-blog-control u-post-content u-text u-text-2 fr-view">
                                    {!! $post->excerpt !!}</div><!--/blog_post_content--><!--blog_post_readmore-->
                                <a href="/blog/{{ $post->slug }}"
                                    class="u-blog-control u-border-2 u-border-palette-1-base u-btn u-btn-rectangle u-button-style u-none u-btn-1"><!--blog_post_readmore_content--><!--options_json--><!--{"content":"","defaultValue":"Read More"}--><!--/options_json-->Read
                                    More<!--/blog_post_readmore_content--></a><!--/blog_post_readmore-->
                            </div><!--/blog_post_metadata--><!--blog_post_content-->
                        </div>
                    </div>
                @endforeach
                <!--/blog_post--><!--blog_post-->
                <!--/blog_post-->
            </div><!--/blog-->
        </div>
    </section>
@endsection
