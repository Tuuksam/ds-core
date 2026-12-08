# Class reference (version 2026.12.27)

Generated from the CSS. Every class is a plain `.elementor .NAME` rule. Add classes in the Elementor class picker; combine several on one element. A later rule wins: base classes first, modifiers (suffixes) after.

Responsive suffixes: `-tablet-landscape` (max 1200px), `-tablet` (max 1024px), `-mobile` (max 767px).


## 02 Classes - Layout


### Section

Full-width background + vertical padding. Content sits in the middle column (grid: full / content / full).
Example: section-m theme-light w-normal

Classes: `section` `section-xxs` `section-xs` `section-s` `section-m` `section-l` `section-xl` `section-xxl` `section-none` `section-top-none` `section-bottom-none` `section-merge-top` `section-center`


### W (content width)

Maximum width of the content column. On small screens they are all the same: the gutter always stays at the sides.
Example: w-text | w-narrow | w-normal | w-wide | w-full

Classes: `w-text` `w-narrow` `w-normal` `w-wide` `w-full`


### Gutter (distance to the screen edge)

Fluid distance to the edge. none = content touches the edge. A suffix applies from that width downwards.
Example: gutter-none-mobile

Classes: `gutter-none` `gutter-none-tablet-landscape` `gutter-none-tablet` `gutter-none-mobile` `gutter-s` `gutter-s-tablet` `gutter-s-mobile` `gutter-l` `gutter-l-tablet` `gutter-l-mobile`


### Bleed (a child reaches the screen edge)

Works on a DIRECT child of a section. bleed = full width; bleed-out = to the outer edge inside a split; bleed-y = also to the section's top/bottom edge; bleed-off-* = back into the content column.
Example: image: bleed-out bleed-y bleed-off-mobile

Classes: `bleed` `bleed-left` `bleed-right` `bleed-off-tablet-landscape` `bleed-off-tablet` `bleed-off-mobile` `bleed-y` `bleed-y-top` `bleed-y-bottom` `bleed-out`


### Split (two columns)

The first two children of a section side by side. split-NN = share of the first child, split-reverse = mirror the sides (DOM order stays), split-gap-* = gap, split-keep-* / split-stack-* = when it stacks.
Example: split split-40 split-reverse split-gap-l

Classes: `split` `split-gap-xs` `split-gap-xs-mobile` `split-gap-s` `split-gap-s-mobile` `split-gap-m` `split-gap-m-mobile` `split-gap-l` `split-gap-l-mobile` `split-gap-xl` `split-gap-xl-mobile` `split-gap-none` `split-gap-none-mobile` `split-30` `split-40` `split-60` `split-70` `split-reverse` `split-keep-tablet` `split-keep-mobile` `split-stack-tablet-landscape`


### Stack-reverse

When stacked, the second child comes before the first.
Example: stack-reverse-tablet

Classes: `stack-reverse-tablet-landscape` `stack-reverse-tablet` `stack-reverse-mobile`


### Overlap-up

Pulls a section up over the one above it (e.g. cards overlapping a hero). Give the section above enough bottom padding.
Example: section-none overlap-up-l w-normal

Classes: `overlap-up-m` `overlap-up-l` `overlap-up-xl`


### Sticky

Sticky block (e.g. a sidebar). sticky-off-* turns it off.
Example: sticky sticky-off-tablet

Classes: `sticky` `sticky-off-tablet` `sticky-off-mobile`


### Bg (background image)

Put an image as the FIRST child with bg-media. bg-dim on the section (+ -light / -heavy) darkens it.
Example: section-xl theme-dark bg-dim

Classes: `bg-media` `bg-dim` `bg-dim-left` `bg-dim-light` `bg-dim-heavy`


### Motion

rise = children fade up one after another, marquee = endless scrolling row (editor shows a normal row), bg-zoom = slow zoom on a bg-media image.
Example: row row-center marquee fs-4xl

Classes: `bg-zoom` `rise` `marquee`


## 03 Classes - Grid & Flex


### Cols (columns)

Flex-wrap row of equal boxes. n-* sets how many per row. cols-start/center/end = where the leftover boxes sit.
Example: cols n-5 n-3-tablet n-1-mobile cols-center

Classes: `cols` `cols-start` `cols-center` `cols-end` `cols-start-tablet` `cols-center-tablet` `cols-end-tablet` `cols-start-mobile` `cols-center-mobile` `cols-end-mobile`


### N (boxes per row)

n-1 ... n-6. A suffix changes the number from that width downwards.
Example: n-4 n-2-tablet n-1-mobile

Classes: `n-1` `n-2` `n-3` `n-4` `n-5` `n-6` `n-1-tablet-landscape` `n-2-tablet-landscape` `n-3-tablet-landscape` `n-4-tablet-landscape` `n-5-tablet-landscape` `n-6-tablet-landscape` `n-1-tablet` `n-2-tablet` `n-3-tablet` `n-4-tablet` `n-5-tablet` `n-6-tablet` `n-1-mobile` `n-2-mobile` `n-3-mobile` `n-4-mobile` `n-5-mobile` `n-6-mobile`


### Col-w (box width)

Box narrower than the row and centered (e.g. 70% on tablet). col-w-auto resets it.
Example: col-w-70-tablet col-w-auto-mobile

Classes: `col-w-70` `col-w-auto` `col-w-70-tablet` `col-w-auto-tablet` `col-w-70-mobile` `col-w-auto-mobile`


### Span (box over several slots)

span-N works on a child of cols or cols-grid; row-span-N (cols-grid only) spans rows. span-1 / row-span-1 with a suffix restore one slot.
Example: span-2 span-1-mobile | row-span-2

Classes: `span-2` `span-3` `span-full` `span-1` `span-2-tablet` `span-3-tablet` `span-full-tablet` `span-1-tablet` `span-2-mobile` `span-3-mobile` `span-full-mobile` `span-1-mobile` `row-span-2` `row-span-3` `row-span-1` `row-span-2-tablet` `row-span-3-tablet` `row-span-1-tablet` `row-span-2-mobile` `row-span-3-mobile` `row-span-1-mobile`


### Cols-grid (2d grid)

A real grid with --n columns (set by n-*). Items can span columns and rows: bento, gallery, footer columns.
Example: cols-grid n-4 n-2-tablet n-1-mobile

Classes: `cols-grid`


### Cols-auto (automatic grid)

The number of columns comes from the free space, col-min-* sets the smallest width. No breakpoints needed.
Example: cols-auto col-min-m

Classes: `cols-auto` `cols-fill` `col-min-xxs` `col-min-xs` `col-min-s` `col-min-m` `col-min-l` `col-min-xl` `col-min-xxl`


### Stack / row

stack = vertical flow, row = horizontal (buttons, tags). The gap comes from a gap-* class.
Example: stack gap-s | row row-center

Classes: `stack` `row` `row-start` `row-center` `row-end` `row-between` `row-nowrap` `row-fit`


### Gap

Only sets --g, which stack, row, cols and card read. -mobile = smaller on phones.
Example: gap-m gap-xs-mobile

Classes: `gap-xxs` `gap-xxs-mobile` `gap-xs` `gap-xs-mobile` `gap-s` `gap-s-mobile` `gap-m` `gap-m-mobile` `gap-l` `gap-l-mobile` `gap-xl` `gap-xl-mobile` `gap-xxl` `gap-xxl-mobile` `gap-none` `gap-none-mobile`


### Alignment

items-* = all children, self-* = one child, v-center = center the content vertically.
Example: items-center self-stretch

Classes: `items-start` `self-start` `items-center` `self-center` `items-end` `self-end` `items-stretch` `self-stretch` `v-center` `justify-center`


### Pad (padding)

Inner padding of a component (space scale). x = left+right, y = top+bottom.
Example: pad-m | pad-y-xl | pad-none-mobile

Classes: `pad-xxs` `pad-xs` `pad-x-xs` `pad-y-xs` `pad-s` `pad-x-s` `pad-y-s` `pad-m` `pad-x-m` `pad-y-m` `pad-l` `pad-x-l` `pad-y-l` `pad-xl` `pad-x-xl` `pad-y-xl` `pad-xxl` `pad-none` `pad-none-tablet` `pad-none-mobile` `pad-x-none-mobile` `pad-y-none-mobile`


### Min-h (minimum height)

Fluid height (svh). Use with v-center / items-center.
Example: min-h-l v-center

Classes: `min-h-xxs` `min-h-xs` `min-h-s` `min-h-m` `min-h-l` `min-h-xl` `min-h-xxl` `min-h-screen` `min-h-none-tablet` `min-h-none-mobile`


## 04 Classes - Components


### Color (background, text, line)

Quick color helpers from the palette. bg-brand / bg-accent / bg-dark set a matching text color automatically (auto contrast). For whole sections prefer theme-*, which also recolors buttons and links.
Example: bg-surface | color-brand | border-line

Classes: `color-brand` `color-accent` `color-fg` `color-white` `color-success` `color-error` `bg-surface` `bg-brand` `bg-accent` `bg-tint` `bg-dark` `bg-transparent` `border-line` `border-top-line` `border-bottom-line`


### Theme (color roles)

One class swaps the whole palette: background, text, surface, lines, link, buttons. Cards and buttons read these roles.
Example: section-m theme-dark

Classes: `theme-light` `theme-tint` `theme-dark` `theme-brand` `theme-accent`


### Card

card = shared base. card-media = image edge to edge; card-side / -reverse = image beside the text; card-overlay = text on top of the image; hover classes only on clickable cards; card-stretch = the button is the link, the whole card is the click area.
Example: card card-pad-m radius-l card-shadow card-hover card-stretch

Classes: `card` `card-outline` `card-flat` `card-shadow` `card-brand` `card-dark` `card-center` `card-media` `card-media-30` `card-media-40` `card-media-50` `card-side` `card-side-reverse` `card-overlay` `card-hover` `card-hover-soft` `card-hover-zoom` `card-stretch`


### Card padding

card-pad-* = padding of the whole card; card-body + card-body-pad-* = the text area's own padding (use with card-pad-none).
Example: card card-pad-l | card card-pad-none + card-body card-body-pad-xl

Classes: `card-pad-none` `card-pad-xs` `card-pad-s` `card-pad-m` `card-pad-l` `card-pad-xl` `card-body` `card-body-pad-none` `card-body-pad-xs` `card-body-pad-s` `card-body-pad-m` `card-body-pad-l` `card-body-pad-xl`


### Radius / shadow

Corner radius (clips the content) and shadow.
Example: radius-l shadow-m

Classes: `radius-xxs` `radius-xs` `radius-s` `radius-m` `radius-l` `radius-xl` `radius-xxl` `radius-none` `radius-pill` `shadow-s` `shadow-m` `shadow-l` `shadow-none` `radius-media` `radius-card` `radius-top-s` `radius-top-m` `radius-top-l` `radius-top-xl`


### Btn (button)

Size = font-size, padding in em. A variant only sets variables, the color comes from the theme.
Example: btn btn-outline btn-l

Classes: `btn` `btn-nowrap` `btn-xs` `btn-s` `btn-l` `btn-xl` `btn-xxl` `btn-outline` `btn-secondary` `btn-ghost` `btn-brand` `btn-glass` `btn-square` `btn-block`


## 05 Classes - Text & Misc


### Fs (font size)

Fluid font sizes xxs ... 5xl.
Example: fs-xxl

Classes: `fs-xxs` `fs-xs` `fs-s` `fs-m` `fs-l` `fs-xl` `fs-xxl` `fs-3xl` `fs-4xl` `fs-5xl` `fs-giant`


### Font (weight, line-height, family, link)

fw-* weight, lh-* line-height, tracking-* letter-spacing, font-body / font-heading family (set per client in 00 Brand), heading = tight display look, link = underlined text link.
Example: heading fw-bold lh-tight | link

Classes: `fw-regular` `fw-medium` `fw-semibold` `fw-bold` `fw-black` `lh-tight` `lh-snug` `lh-normal` `lh-loose` `tracking-tight` `tracking-wide` `uppercase` `font-body` `font-heading` `heading` `link`


### Text (alignment, columns)

Text alignment (with suffixes) and text-cols-2 (two columns from 768px up).
Example: text-center text-left-mobile

Classes: `text-left` `text-left-tablet` `text-left-mobile` `text-center` `text-center-tablet` `text-center-mobile` `text-right` `text-right-tablet` `text-right-mobile` `text-balance` `text-cols-2` `text-pretty`


### Text roles

measure = readable line length, eyebrow = small label, lead = intro paragraph, muted = quieter text.
Example: eyebrow | lead | muted

Classes: `measure` `measure-center` `eyebrow` `lead` `muted`


### Img / ratio

Image fill and aspect ratio.
Example: img-cover ratio-16-9

Classes: `img-cover` `ratio-16-9` `ratio-4-3` `ratio-3-2` `ratio-1-1` `ratio-3-4`


### Hide / misc

Hide at a given width; a few small helpers.
Example: hide-mobile

Classes: `hide-desktop` `hide-tablet` `hide-mobile` `hide-tablet-down` `pos-relative` `overflow-clip`


## 06 Classes - Content


### List (marker on the first line)

list-bullet / -square / -check / -arrow / -number on the list (or its widget). The marker is one line tall and centered, so it follows the font size. Color comes from the theme (--link); -mark-accent / -mark-text change it, -gap-s/-l the spacing, -cols-2 two columns, -divided lines between items.
Example: list-check list-gap-l | list-bullet list-mark-accent

Classes: `list-bullet` `list-square` `list-check` `list-arrow` `list-number` `list-gap-s` `list-gap-l` `list-mark-accent` `list-mark-text` `list-cols-2` `list-divided`


### Form

form on the Elementor Pro Form widget: fields, labels, focus ring and submit button follow the theme (works on any brand, light or dark section).
Example: form

Classes: `form`


### Nav / link-list

nav-menu on the Elementor Nav Menu widget colors it from the theme (any brand works). link-list on a text widget with a list of links: no bullets, quiet links, hover in the link color.
Example: nav-menu | link-list

Classes: `nav-menu` `link-list`


### Accordion

accordion-card on the Elementor accordion widget: every item is one rounded card, the corners stay round open or closed, whatever colors title and content have.
Example: accordion-card

Classes: `accordion-card`


### Header

header-sticky = stays on top. header-shrink = sticky and gets smaller on scroll (CSS only). header-logo on the logo: --logo-h sets the size, --header-pad the padding.
Example: header-shrink + header-logo

Classes: `header-sticky` `header-shrink` `header-logo`


### Article (long text)

Typography for blog posts and legal pages: headings, paragraphs, lists, quote, table, image. Put article on the text or post-content widget. Its sizes are independent of the page: article-fs-* = body size, article-lh-* = line height, article-gap-* = space after paragraphs, article-head-s/-l = heading sizes, article-head-space-s/-l = space before/after headings. Any value can also be set directly: --article-fs, --article-gap, --article-h2, --article-h3, --article-h-before, --article-h-after.
Example: article article-fs-l article-gap-l article-head-space-l

Classes: `article` `article-fs-s` `article-fs-m` `article-fs-l` `article-lh-tight` `article-lh-loose` `article-gap-s` `article-gap-l` `article-head-s` `article-head-l` `article-head-space-s` `article-head-space-l`


### No-click

Element ignores the mouse.
Example: no-click

Classes: `no-click`
