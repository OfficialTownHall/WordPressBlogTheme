# TownHall Blog — WordPress Theme

WordPress blog theme combining:
- Header and footer from the TownHall promotional website (townhall.software)
- Blog page and blog post page content/layout from the TownHall client-side app front end

## Install
1. In WordPress: Appearance → Themes → Add New → Upload Theme.
2. Upload `townhall-blog.zip`, install, and activate.
3. Appearance → Menus: assign Primary / Footer menus (promotional-site links are used until menus are assigned).
4. Appearance → Widgets: add widgets to Blog Sidebar / Footer Newsletter (defaults are shown until then).
5. Set featured images on posts for the slider, cards, and single-post header.

Templates: index, home, single, page, archive, search, 404, comments, sidebar, search form.

## Featured blog posts (slider)
On the Edit Post screen, use the **Featured Blog Post** box in the right-hand
options: check **"Make this a featured blog post"** and update the post. The
post's featured image, title, author, date, categories, tags, and excerpt then
appear in the primary slider at the top of the blog index page (up to 7
featured posts, newest first). Uncheck it to remove the post from the slider.
If no posts are checked, the slider falls back to the latest posts.

## Facebook / X sharing (Open Graph)
Built in — no plugin needed. Every post/page shares with its featured
image, title, and excerpt/description (`og:*` + `twitter:card
summary_large_image` + JSON-LD); the blog index and archives use the site
title/description and the theme's default 1200×630 share image
(`assets/images/og-default.jpg`). Set a featured image (1200×630 or larger
recommended) on each post for the best preview. If Yoast SEO, Rank Math,
All in One SEO, SEOPress, or The SEO Framework is active, the theme detects
it and does not print duplicate tags; override with the
`townhall_blog_social_meta` filter. Add an X handle with the
`townhall_blog_twitter_site` filter.
