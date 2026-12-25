# VN Story Card

A WordPress plugin that adds story cards and a story card slider to the UX Builder, for sites built with the [Flatsome](https://uxthemes.com) theme.

## Features

- **VN Story Card** element: a title and button on one side, an image on the other. The columns stack on mobile.
- Picks an existing post and uses its title, link and featured image. Each of them can be replaced with a custom value.
- Post search in the element ignores upper and lower case.
- **VN Story Cards Slider** element: shows several cards as slides, using the slider that ships with Flatsome.
- Slider options for arrows, bullets, auto slide, pause on hover, looping, dragging and style.
- Both elements also work as shortcodes.

## Requirements

- WordPress
- Flatsome theme, active. The cards are rendered with Flatsome shortcodes.

## Installation

1. Download this repository and place it in `wp-content/plugins/vn-story-card`.
2. Activate **VN Story Card** from the Plugins screen.

## Usage

### UX Builder

1. Open a page in the UX Builder.
2. Add **VN Story Card** or **VN Story Cards Slider** from the Content category.
3. Choose a post. Fill in the title, link or image only if you want to replace the ones from the post.

### Shortcodes

A single card:

```
[vn_story_card post_id="123" button_text="Read the story"]
```

A slider with two cards:

```
[vn_story_cards timer="4000" nav_style="simple" bullets="false"]
[vn_story_card post_id="123"]
[vn_story_card post_id="456" title="Custom title"]
[/vn_story_cards]
```

Attributes of `vn_story_card`:

| Attribute | Default | Description |
| --- | --- | --- |
| `post_id` | | ID of a published post |
| `title` | post title | Card title |
| `link` | post link | URL for the button and the image |
| `image` | featured image | Attachment ID |
| `button_text` | `Nội dung câu chuyện` | Button label |
| `target` | | `_blank` opens the button link in a new window |
| `class` | | Extra CSS class |
| `visibility` | | `hidden`, or a Flatsome visibility class such as `hide-for-small` |

Main attributes of `vn_story_cards`:

| Attribute | Default | Description |
| --- | --- | --- |
| `auto_slide` | `true` | Change slides automatically |
| `timer` | `6000` | Time per slide in milliseconds |
| `pause_hover` | `true` | Pause while the pointer is over the slider |
| `arrows` | `true` | Show the arrows |
| `hide_nav` | | `true` keeps the arrows always visible |
| `nav_style` | `circle` | `circle`, `simple` or `reveal` |
| `nav_color` | `light` | `light` or `dark` |
| `nav_size` | `large` | `large` or `normal` |
| `nav_pos` | | `outside` places the arrows outside the slider |
| `bullets` | `true` | Show the bullets |
| `bullet_style` | `circle` | `circle`, `dashes`, `dashes-spaced`, `simple` or `square` |
| `style` | `normal` | `normal`, `container`, `focus` or `shadow` |
| `infinitive` | `true` | Loop from the last slide to the first |
| `draggable` | `true` | Allow dragging |
| `class` | | Extra CSS class |

### Good to know

- A card without a title is not shown. This happens when no custom title is set and the post is missing or not published.
- Inside the slider, only `vn_story_card` shortcodes are shown. Other content between them is left out.
- Some option labels in the UX Builder and the default button label are in Vietnamese.

## Changelog

### 1.0.3

- Post search also matches the search term exactly as typed.

### 1.0.2

- Make post search in the UX Builder case-insensitive.
- List all posts in the post selector.

### 1.0.1

- Add a CSS class option to the slider.

### 1.0.0

- Initial release.

## Author

Hoang Nam (https://github.com/vannamhh)

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

The slider shortcode is based on the `ux_slider` shortcode in the Flatsome theme by UX-Themes, whose PHP code is licensed under the GPL.
