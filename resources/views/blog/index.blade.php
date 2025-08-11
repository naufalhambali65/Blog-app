@extends('blog.layouts.main')
@section('container')
    <section class="skrollable u-clearfix u-container-align-center u-image u-parallax u-shading u-uploaded-video u-section-1"
        id="carousel_2c9f" data-image-width="1060" data-image-height="706">
        <div class="u-clearfix u-sheet u-valign-middle u-sheet-1">
            <h1 class="u-align-center u-text u-text-default u-text-1" style="font-size: 1.8rem;">
                "Where the Trees Speak and Stories Grow"<br>
                <span style="font-size: 1.2rem;">Writing inspired by the wisdom of the wild.</span>
            </h1>
            <p class="u-align-center u-text u-text-default u-text-2" data-animation-name="customAnimationIn"
                data-animation-duration="1500" data-animation-delay="800">
                {{-- Image attribution removed for clean look --}}
            </p>
        </div>
    </section>
    <section class="u-align-center u-clearfix u-container-align-center u-section-2" id="sec-6646">
        <div class="u-clearfix u-sheet u-valign-middle u-sheet-1">
            <h2 class="u-align-center u-text u-text-default u-text-1" data-animation-name="customAnimationIn"
                data-animation-duration="1500" data-animation-delay="500">Our latest blogs!</h2>
            <!--blog--><!--blog_options_json--><!--{"type":"Recent","source":"","tags":"","count":""}--><!--/blog_options_json-->
            <div class="u-blog u-expanded-width u-blog-1" data-items-per-page="4" data-site-sorting-prop="created"
                data-site-sorting-order="desc" data-blog-id="blog-1">
                <div class="u-list-control"></div>
                <div class="u-repeater u-repeater-1"><!--blog_post-->
                    {{-- ! BLOG START HERE --}}
                    @foreach ($posts as $post)
                        <div class="u-blog-post u-repeater-item">
                            <div class="u-container-layout u-similar-container u-valign-top u-container-layout-1">
                                <!--blog_post_image-->
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                                    class="u-blog-control u-expanded-width u-image u-image-round u-radius u-image-1"
                                    data-image-width="1380" data-image-height="920"
                                    data-href="/blog/{{ $post->slug }}"><!--/blog_post_image--><!--blog_post_header-->
                                <h2 class="u-blog-control u-text u-text-2">
                                    <a class="u-post-header-link" href="/blog/{{ $post->slug }}">
                                        {{ $post->title }}
                                    </a>
                                </h2><!--/blog_post_header--><!--blog_post_content-->
                                <div class="u-blog-control u-post-content u-text u-text-3 fr-view">
                                    {!! $post->excerpt !!}
                                </div>
                                <!--/blog_post_content--><!--blog_post_metadata-->
                                <div class="u-blog-control u-metadata u-metadata-1"><!--blog_post_metadata_date--><span
                                        class="u-meta-date u-meta-icon">{{ $post->created_at->diffForHumans() }}</span><!--/blog_post_metadata_date-->
                                    <span class="u-meta-category u-meta-icon"><a
                                            href="/blog?category={{ $post->category->slug }}">{{ $post->category->name }}</a></span><!--/blog_post_metadata_category--><!--blog_post_metadata_comments-->
                                    <span class="u-meta-comments u-meta-icon"><!--blog_post_metadata_comments_content-->
                                        By
                                        {{ $post->author->name }}<!--/blog_post_metadata_comments_content--></span><!--/blog_post_metadata_comments-->
                                </div><!--/blog_post_metadata--><!--blog_post_readmore-->
                                <a href="/blog/{{ $post->slug }}"
                                    class="u-active-palette-1-base u-align-center u-blog-control u-border-2 u-border-active-white u-border-hover-palette-1-base u-border-palette-1-base u-btn u-btn-round u-button-style u-hover-palette-1-base u-none u-radius u-text-active-white u-text-hover-white u-btn-1"
                                    data-animation-name="" data-animation-duration="0" data-animation-delay="0"
                                    data-animation-direction=""><!--blog_post_readmore_content--><!--options_json--><!--{"content":"","defaultValue":"Read More"}--><!--/options_json-->Read
                                    More<!--/blog_post_readmore_content--></a><!--/blog_post_readmore-->
                            </div>
                        </div>
                    @endforeach
                    {{-- ! ENDED HERE --}}
                </div>
                <div class="u-list-control"></div>
            </div><!--/blog-->
            <a href="/blog"
                class="u-active-palette-1-base u-align-center u-border-2 u-border-active-white u-border-hover-palette-1-base u-border-palette-1-light-1 u-btn u-btn-round u-button-style u-hover-palette-1-base u-palette-1-light-1 u-radius u-text-active-white u-text-hover-white u-btn-5"
                data-animation-name="" data-animation-duration="0" data-animation-delay="0"
                data-animation-direction="">Learn more </a>
        </div>
    </section>
    {{-- <section class="u-align-center u-clearfix u-container-align-center u-white u-section-3" id="carousel_ce6e">
        <div class="u-clearfix u-sheet u-valign-middle u-sheet-1">
            <div class="data-layout-selected u-clearfix u-expanded-width u-layout-wrap u-layout-wrap-1">
                <div class="u-layout">
                    <div class="u-layout-row">
                        <div class="u-container-style u-layout-cell u-palette-1-light-2 u-radius u-shape-round u-size-22-lg u-size-22-xl u-size-60-md u-size-60-sm u-size-60-xs u-layout-cell-1"
                            data-animation-name="customAnimationIn" data-animation-duration="1500">
                            <div class="u-container-layout u-valign-middle u-container-layout-1">
                                <div class="u-image u-image-circle u-image-1" alt="" data-image-width="740"
                                    data-image-height="1109"></div>
                                <h3 class="u-align-left u-text u-text-1">Naufal Syafiq Hambali</h3>
                                <p class="u-align-left u-text u-text-default u-text-2"> Lorem ipsum dolor sit amet,
                                    consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
                                    magna aliqua. </p>
                            </div>
                        </div>
                        <div class="u-container-align-center-lg u-container-align-center-xl u-container-align-left-md u-container-style u-layout-cell u-size-38-lg u-size-38-xl u-size-60-md u-size-60-sm u-size-60-xs u-layout-cell-2"
                            data-animation-name="customAnimationIn" data-animation-duration="1500"
                            data-animation-delay="500">
                            <div
                                class="u-container-layout u-valign-middle-lg u-valign-middle-md u-valign-middle-xl u-container-layout-2">
                                <div class="u-form u-form-1">
                                    <form action="/send-message" method="post"
                                        class="u-clearfix u-form-spacing-28 u-form-vertical u-inner-form" name="form1"
                                        style="padding: 0px;">
                                        @csrf
                                        <div class="u-form-group u-form-name u-form-partition-factor-2 u-form-group-1">
                                            <label for="name-8e54" class="u-label">First Name</label>
                                            <input type="text" placeholder="Enter your First Name" id="name-8e54"
                                                name="first_name"
                                                class="u-border-2 u-border-no-left u-border-no-right u-border-no-top u-border-palette-1-light-1 u-input u-input-rectangle u-none"
                                                required="">
                                        </div>
                                        <div class="u-form-group u-form-name u-form-partition-factor-2 u-form-group-2">
                                            <label for="name-8e54" class="u-label">Last Name</label>
                                            <input type="text" placeholder="Enter your Last Name" id="name-8e54"
                                                name="last_name"
                                                class="u-border-2 u-border-no-left u-border-no-right u-border-no-top u-border-palette-1-light-1 u-input u-input-rectangle u-none"
                                                required="">
                                        </div>
                                        <div class="u-form-email u-form-group u-form-partition-factor-2">
                                            <label for="email-c6a3" class="u-label">Email</label>
                                            <input type="email" placeholder="Enter a valid email address"
                                                id="email-c6a3" name="email"
                                                class="u-border-2 u-border-no-left u-border-no-right u-border-no-top u-border-palette-1-light-1 u-input u-input-rectangle u-none"
                                                required="">
                                        </div>
                                        <div class="u-form-group u-form-partition-factor-2 u-form-phone u-form-group-4">
                                            <label for="phone-84d9" class="u-label">Phone</label>
                                            <input type="tel"
                                                pattern="\+?\d{0,3}[\s\(\-]?([0-9]{2,3})[\s\)\-]?([\s\-]?)([0-9]{3})[\s\-]?([0-9]{2})[\s\-]?([0-9]{2})"
                                                placeholder="Enter your phone (e.g. +14155552675)" id="phone-84d9"
                                                name="phone"
                                                class="u-border-2 u-border-no-left u-border-no-right u-border-no-top u-border-palette-1-light-1 u-input u-input-rectangle u-none"
                                                required="">
                                        </div>
                                        <div class="u-form-group u-form-message">
                                            <label for="message-c6a3" class="u-label">Message</label>
                                            <textarea placeholder="Enter your message" rows="4" cols="50" id="message-c6a3" name="message"
                                                class="u-border-2 u-border-no-left u-border-no-right u-border-no-top u-border-palette-1-light-1 u-input u-input-rectangle u-none"
                                                required=""></textarea>
                                        </div>
                                        <div class="u-align-center u-form-group u-form-submit">
                                            <button type="submit"
                                                class="u-active-palette-1-light-1 u-border-none u-btn u-btn-round u-btn-submit u-button-style u-hover-palette-1-light-1 u-palette-1-dark-1 u-radius u-btn-1">Submit</button>
                                            <input type="submit" value="submit" class="u-form-control-hidden">
                                        </div>
                                        <div class="u-form-send-message u-form-send-success">Thank you! Your message
                                            has been sent.</div>
                                        <div class="u-form-send-error u-form-send-message">Unable to send your message.
                                            Please fix errors then try again.</div>
                                        <input type="hidden" value="" name="recaptchaResponse">
                                        <input type="hidden" name="formServices" value="">
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
@endsection
