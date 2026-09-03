# 🎂 Interactive Birthday Surprise Website

An interactive and animated **birthday surprise web experience** designed as a small gamified journey. Instead of displaying a simple birthday message, the website takes the user through a series of interactive challenges before revealing a personalized birthday celebration.

The experience combines **PHP, HTML, CSS, and JavaScript** to create an immersive interface featuring animated stars, candles, balloons, confetti, fireworks, and personalized birthday wishes.

---

## ✨ Features

### 🌟 1. Interactive Intro

The experience begins with a cinematic birthday introduction.

* Personalized recipient name
* Animated birthday cake emoji
* "A Special Surprise" badge
* Animated golden typography
* Glowing background effects
* "Begin the Journey" button
* Responsive design for different screen sizes

---

### ⭐ 2. Catch the Stars — Level 1

The first challenge asks the user to collect **8 hidden stars**.

Users must:

* Find the dimly visible stars
* Click each star
* Watch the star glow when collected
* See an animated burst effect
* Track progress using a progress bar
* Automatically move to the next level after collecting all 8 stars

The stars are positioned dynamically inside an interactive arena and include floating animations.

**Objective:**

> Collect all 8 stars to continue the birthday journey.

---

### 🕯️ 3. Light the Candles — Level 2

The second challenge presents a beautifully styled birthday cake with **6 candles**.

Users must:

* Click each candle
* Light the flame
* Activate the candle glow
* Track progress from `0 / 6` to `6 / 6`
* Automatically continue after lighting all candles

Each candle has its own color combination and animated flame effect.

**Objective:**

> Light all 6 candles and continue to the next challenge.

---

### 🎈 4. Pop the Balloons — Level 3

The third challenge features **5 animated floating balloons**.

Users can:

* Click the balloons
* Pop individual balloons
* Trigger an explosion animation
* Generate particle effects
* Track balloon progress
* Automatically proceed after popping all 5 balloons

The balloons continuously move and sway, making the interaction more dynamic.

**Objective:**

> Pop all 5 balloons to unlock the final stage.

---

### ✨ 5. Make a Wish

After completing all three challenges, the user reaches the final interactive step.

The screen displays:

* Collected stars
* A completion message
* Animated stars
* A personalized "Make a Wish" button

The button triggers the final birthday reveal.

---

### 🎆 6. Birthday Reveal

The final screen provides the personalized birthday celebration.

It includes:

* Animated "Happy Birthday" message
* Large personalized recipient name
* Five personalized birthday wishes
* Animated entrance effects
* Falling confetti
* Fireworks
* Glowing typography
* Final personalized message

The current project is personalized for **Dinith** and contains five birthday wishes.

---

## 🛠️ Technologies Used

| Technology       | Purpose                                                |
| ---------------- | ------------------------------------------------------ |
| **PHP**          | Dynamic personalization and rendering birthday content |
| **HTML5**        | Page structure                                         |
| **CSS3**         | Styling, animations, layouts and visual effects        |
| **JavaScript**   | Game logic and interactive functionality               |
| **Google Fonts** | Custom typography                                      |

### Fonts

The project uses:

* **Cinzel Decorative** — Main decorative headings
* **Raleway** — General interface text
* **Dancing Script** — Handwritten-style birthday messages

The fonts are loaded through Google Fonts in the project.

---

## 🎨 Design

The website uses a **cosmic birthday theme** combining dark space backgrounds with vibrant celebration colors.

### Main Color Palette

* 🌟 Gold — `#FFD700`
* 🟠 Orange — `#FFA500`
* 💗 Pink — `#FF6EB4`
* 🔵 Cyan — `#00E5FF`
* 🟣 Purple — `#1A0533`
* 🌌 Dark Navy — `#06061A`

The interface uses gradients, glowing effects, blur effects, animations and glass-style cards to create a futuristic birthday atmosphere.

---

## 🧩 Application Flow

```text
                ┌──────────────────────┐
                │     INTRO SCREEN     │
                │  Begin the Journey   │
                └──────────┬───────────┘
                           │
                           ▼
                ┌──────────────────────┐
                │   LEVEL 1: STARS     │
                │    ⭐ Catch 8 Stars  │
                └──────────┬───────────┘
                           │
                       8 / 8
                           │
                           ▼
                ┌──────────────────────┐
                │ LEVEL 2: CANDLES     │
                │   🕯️ Light 6 Candles │
                └──────────┬───────────┘
                           │
                       6 / 6
                           │
                           ▼
                ┌──────────────────────┐
                │ LEVEL 3: BALLOONS    │
                │   🎈 Pop 5 Balloons  │
                └──────────┬───────────┘
                           │
                       5 / 5
                           │
                           ▼
                ┌──────────────────────┐
                │    MAKE A WISH       │
                │        ✨            │
                └──────────┬───────────┘
                           │
                           ▼
                ┌──────────────────────┐
                │   BIRTHDAY REVEAL    │
                │ 🎂 Happy Birthday!   │
                │  🎆 🎉 🎊 ✨ 🌟      │
                └──────────────────────┘
```

---

## 📁 Project Structure

A simple version of the project can be organized as:

```text
birthday-surprise/
│
├── index.php
├── README.md
│
├── assets/
│   ├── images/
│   ├── audio/
│   └── fonts/
│
└── screenshots/
    ├── intro.png
    ├── stars.png
    ├── candles.png
    ├── balloons.png
    └── reveal.png
```

> If the current project contains everything inside a single PHP file, the existing structure can remain unchanged. The folders above are recommended for future organization.

---

## ⚙️ How It Works

### Dynamic Personalization

The recipient's name is defined in PHP:

```php
$name = "Dinith";
```

This variable is reused throughout the page, including the title, introduction, cake message, wish button and final reveal.

Birthday wishes are stored in a PHP array:

```php
$wishes = [
    "Birthday wish 1",
    "Birthday wish 2",
    "Birthday wish 3",
    "Birthday wish 4",
    "Birthday wish 5"
];
```

The wishes are then displayed dynamically during the final reveal.

---

## 🎮 Game Logic

The application maintains three main progress variables:

```javascript
let starsCollected = 0;
let candlesLit = 0;
let balloonsPopped = 0;
```

The project has a total of **6 screens**:

```javascript
const labels = [
    'intro',
    'stars',
    'candles',
    'balloons',
    'wish',
    'reveal'
];
```

The screen navigation is controlled using JavaScript, with each completed challenge automatically unlocking the next screen.

---

## ⭐ Star Challenge

The star challenge creates 8 interactive stars and places them at predefined positions inside the star arena.

```javascript
const emojis = [
    '⭐','🌟','✨','💫',
    '⭐','🌟','✨','💫'
];
```

When a star is clicked:

1. It becomes visually highlighted.
2. The collected-star counter increases.
3. A burst animation appears.
4. The progress bar updates.
5. After `8 / 8`, the application moves to the candle challenge.

---

## 🕯️ Candle Challenge

The candle level generates six candles using JavaScript.

Each candle contains:

* Flame
* Glow ring
* Wick
* Candle body
* Candle drip

Clicking a candle adds the `lit` class and increases the progress counter.

```text
0 / 6
   ↓
1 / 6
   ↓
2 / 6
   ↓
...
   ↓
6 / 6
   ↓
Next Level
```

---

## 🎈 Balloon Challenge

Five balloons are dynamically generated.

Each balloon has:

* Unique color
* Floating animation
* Horizontal sway
* String
* Pop animation
* Particle effects

When all five balloons have been popped, the application automatically moves to the wish screen.

---

## 🎆 Celebration Effects

The final reveal includes multiple CSS and JavaScript animations.

### Confetti

The application dynamically generates **80 confetti elements** during the final reveal.

### Fireworks

Multiple fireworks are positioned around the screen and animated with different delays and sizes.

### Reveal Animation

The final content appears progressively:

```text
Happy Birthday
      ↓
Recipient Name
      ↓
Birthday Wishes
      ↓
Final Message
```

This creates a cinematic reveal rather than displaying everything simultaneously.

---

## 📱 Responsive Design

The interface uses responsive CSS techniques such as:

```css
clamp()
min()
vw
vh
```

This allows the experience to adapt to different screen sizes, including:

* 💻 Desktop
* 💻 Laptop
* 📱 Mobile
* 📲 Tablet

For example, headings use responsive font sizing through `clamp()` so they scale according to the viewport size.

---

## 🚀 Installation & Setup

### 1. Install PHP

Make sure PHP is installed on your computer.

Check the installation:

```bash
php --version
```

---

### 2. Clone or Download the Project

```bash
git clone <YOUR-REPOSITORY-URL>
```

Then enter the project directory:

```bash
cd birthday-surprise
```

---

### 3. Start the PHP Development Server

Run:

```bash
php -S localhost:8000
```

---

### 4. Open the Website

Open your browser and visit:

```text
http://localhost:8000
```

The birthday experience should now be available.

---

## ✏️ Personalizing the Website

You can easily customize the experience by changing the PHP variables at the beginning of the file.

### Change the Name

```php
$name = "Your Name";
```

### Change the Birthday Wishes

```php
$wishes = [
    "Your first birthday wish",
    "Your second birthday wish",
    "Your third birthday wish",
    "Your fourth birthday wish",
    "Your fifth birthday wish"
];
```

### Change the Final Message

```php
$age_message = "Your personalized birthday message";
```

The current implementation uses these variables to personalize the entire experience.

---

## 🔧 Customization Ideas

The project can be extended with additional features such as:

* 🎵 Background birthday music
* 🔊 Sound effects when stars are collected
* 🎈 Balloon popping sounds
* 🕯️ Candle lighting sounds
* 📸 Photo gallery
* 💌 Personalized letter
* 🎁 Virtual gift box
* 🎂 Interactive birthday cake
* ❤️ Heart animation
* 🌙 Night-sky effects
* 📱 Mobile gesture support
* 🎮 More mini-games
* 🏆 Score system
* ⏱️ Timer-based challenges
* 🔐 Secret birthday message
* 📤 Shareable birthday link

---

## 🐛 Troubleshooting

### PHP Code Is Displaying Instead of Running

Make sure you are using a PHP server:

```bash
php -S localhost:8000
```

Do not simply open the `.php` file directly in the browser.

---

### Google Fonts Are Not Loading

The project loads fonts from Google Fonts, so an active internet connection may be required for the external font request.

The website can still function using fallback fonts if the external fonts cannot be loaded.

---

### Animations Are Not Working

Make sure JavaScript is enabled in your browser.

Also check the browser's developer console:

```text
F12 → Console
```

for JavaScript errors.

---

## 🔒 Security Notes

The project currently uses PHP primarily for personalization and rendering.

When displaying user-provided content, the project uses:

```php
htmlspecialchars()
```

for birthday wishes and messages before rendering them into HTML.

For a production deployment, additional input validation and security controls should be added if users are allowed to submit their own content.

---

## 🌐 Browser Compatibility

The website is intended for modern browsers such as:

* Google Chrome
* Microsoft Edge
* Mozilla Firefox
* Safari

For the best experience, use an up-to-date browser with JavaScript enabled.

---

## 📸 Screens

The application consists of six major experiences:

| Screen      | Purpose                                 |
| ----------- | --------------------------------------- |
| 🎂 Intro    | Introduces the birthday surprise        |
| ⭐ Stars     | Collect 8 stars                         |
| 🕯️ Candles | Light 6 candles                         |
| 🎈 Balloons | Pop 5 balloons                          |
| ✨ Wish      | Make the final wish                     |
| 🎆 Reveal   | Display birthday wishes and celebration |

---

## 💡 Project Concept

The main idea behind this project is to transform a traditional birthday greeting into an **interactive digital experience**.

Instead of simply reading:

> "Happy Birthday!"

the recipient becomes part of the experience by completing several small challenges.

The journey follows:

**Explore → Interact → Complete → Celebrate → Reveal**

This makes the birthday greeting more engaging, memorable and personal.

---

## 👨‍💻 Author

**Dinith**

Created as a personalized interactive birthday surprise project.

---

## ❤️ Special Thanks

Built with:

* PHP
* HTML5
* CSS3
* JavaScript
* Google Fonts
* Creativity ✨
* A little bit of birthday magic 🎂

---

## 📄 License

This project is intended for personal and educational use.

You are welcome to modify and customize the project for your own birthday celebrations and learning purposes.

---

# 🎂 Happy Birthday!

**Catch the stars.
Light the candles.
Pop the balloons.
Make a wish.
And let the celebration begin. ✨**
