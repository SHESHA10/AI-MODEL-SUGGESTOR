# AI Model Suggestor

A PHP and MySQL web app that helps you pick the right AI model. Answer four quick questions about your task, budget, speed needs and open-source preference, and the app scores every matching model out of 100 and ranks them for you.

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)
![XAMPP](https://img.shields.io/badge/Server-XAMPP-FB7A24?logo=xampp&logoColor=white)

## Features

- **Smart Quantization engine**: turns your answers into a 0-100 match score for each model and ranks the results.
- **Model comparison**: select several models and compare accuracy, speed, cost and context window side by side.
- **Filter and browse**: narrow the full catalog by task, budget, speed and open-source availability.
- **Model cards**: a detail page for every model with pricing, context window, description and best use cases.
- **Leaderboard**: models ranked by community votes.
- **Seed data**: 16 sample models across 5 task categories (Coding, Writing, Image, Chat, Data Analysis).

## Tech Stack

| Layer    | Technology                          |
|----------|-------------------------------------|
| Backend  | PHP (procedural, `mysqli`)          |
| Database | MySQL / MariaDB                     |
| Frontend | HTML5, CSS3                         |
| Server   | Apache via XAMPP                    |

## Project Structure

```
AI-Model-Suggestor/
├── index.php              # Homepage
├── pages/
│   ├── suggest.php        # Question form (task, budget, speed, open source)
│   ├── result.php         # Scored and ranked suggestions
│   ├── compare.php        # Side-by-side model comparison
│   ├── filter.php         # Browse and filter all models
│   ├── model.php          # Single model card
│   └── leaderboard.php    # Ranking by votes
├── includes/
│   ├── db.php             # Database connection
│   ├── header.php         # Shared header and navigation
│   └── footer.php         # Shared footer
├── assets/
│   └── css/style.css      # All styling
├── database/
│   └── database.sql       # Schema and seed data
├── .gitignore
└── README.md
```

## Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org) (Apache + MySQL + PHP), or any equivalent PHP and MySQL stack

### Installation

1. **Clone the repository** into your XAMPP web root:
   ```bash
   # Windows
   cd C:\xampp\htdocs
   # macOS
   cd /Applications/XAMPP/htdocs

   git clone https://github.com/<your-username>/AI-Model-Suggestor.git
   ```
2. **Start Apache and MySQL** from the XAMPP Control Panel.
3. **Import the database**:
   - Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
   - Click **Import** and choose `database/database.sql`, then click **Go**

   This creates the `ai_model_suggestor` database and loads 16 sample models.
4. **Check the connection settings** in `includes/db.php` (XAMPP defaults shown):
   ```php
   $host   = "localhost";
   $user   = "root";
   $pass   = "";
   $dbname = "ai_model_suggestor";
   ```
5. **Open the app**: [http://localhost/AI-Model-Suggestor/](http://localhost/AI-Model-Suggestor/)

## How the Scoring Works

In `pages/result.php`, every model matching the selected task gets a score out of 100:

| Criterion           | Max points | Rule                                                                              |
|---------------------|-----------:|-----------------------------------------------------------------------------------|
| Budget match        | 30         | 30 for an exact match, 18 if the model is cheaper than the chosen budget          |
| Speed match         | 25         | 25 for an exact match, 15 if you chose Medium and the model is Fast               |
| Open-source match   | 20         | 20 if it matches your preference, or if you chose "Doesn't matter"                |
| Base accuracy       | 25         | The model's `accuracy_score` (1-100) scaled to 25 points                          |

Models are sorted by total score, highest first, and shown as ranked cards.

## Database

A single `models` table holds the catalog:

| Column                               | Description                                  |
|--------------------------------------|----------------------------------------------|
| `name`, `provider`                   | Model name and its maker                     |
| `task`                               | Coding, Writing, Image, Chat, Data Analysis  |
| `budget`                             | Free, Low, Medium, High                      |
| `speed`                              | Fast, Medium, Slow                           |
| `open_source`                        | Yes / No                                     |
| `accuracy_score`, `speed_score`      | 1-100 ratings                                |
| `cost_per_1k_tokens`, `context_window` | Pricing and context size                   |
| `description`, `best_for`            | Model card text                              |
| `votes`                              | Leaderboard votes                            |

### Adding more models

Open phpMyAdmin, go to `ai_model_suggestor` > `models` > **Insert**, or add `INSERT` statements to `database/database.sql` and re-import it. Re-importing resets the table to the seed data.

## Roadmap

- User voting from the model card page
- Prepared statements for all queries
- Admin panel for managing models
- Live pricing data

## Contributing

Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.

## License

Released under the [MIT License](LICENSE).

## Author

Vichu
