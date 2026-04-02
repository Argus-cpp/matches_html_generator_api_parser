import httpx
import json
from datetime import datetime, timedelta
from pathlib import Path
from jinja2 import Environment, FileSystemLoader
from dotenv import load_dotenv
import os
import time

load_dotenv()

# Берем из enviroment (.env файла)
API_TOKEN = os.getenv("PANDASCORE_TOKEN")
BASE_URL = "https://api.pandascore.co"

if not API_TOKEN:
    raise ValueError("PANDASCORE_TOKEN не найден в переменных окружения")

env = Environment(loader=FileSystemLoader("templates"))
env.globals["today"] = datetime.now().strftime("%d %B %Y")

CACHE_DIR = Path("cache")
CACHE_DIR.mkdir(exist_ok=True)


def get_matches(date_from, date_to):
    """Матчи за определенный день"""
    url = f"{BASE_URL}/matches"

    params = {
        "range[begin_at]": f"{date_from.isoformat()},{date_to.isoformat()}",
        "per_page": 100,
        "sort": "begin_at"
    }

    headers = {"Authorization": f"Bearer {API_TOKEN}"}

    try:
        print(f"Запрос к API: {url}")

        response = httpx.get(url, params=params, headers=headers, timeout=30.0)
        response.raise_for_status()
        return response.json()
    except httpx.HTTPStatusError as e:
        print(f"Ошибка API: {e.response.status_code}")
        if e.response.status_code == 508:
            print("Превышен лимит API. Используйте кэш или подождите.")
        return []
    except Exception as e:
        print(f"Ошибка при запросе: {e}")
        return []


def get_matches_with_cache(date_from, date_to):
    """Получение матчей с кэшированием"""
    cache_key = f"{date_from.isoformat()}_{date_to.isoformat()}.json"
    cache_file = CACHE_DIR / cache_key

    # Раскомментируйте если нужен кэш
    if cache_file.exists():
        print(f"📦 Загружаем из кэша: {cache_key}")
        with open(cache_file, 'r', encoding='utf-8') as f:
            return json.load(f)

    print(f"🌐 Запрашиваем API для {date_from} - {date_to}")
    matches = get_matches(date_from, date_to)

    with open(cache_file, 'w', encoding='utf-8') as f:
        json.dump(matches, f, ensure_ascii=False, indent=2)

    return matches


def format_matches(matches):
    """Список матчей"""
    formatted = []
    for match in matches:
        team1_name = "TBD"
        team2_name = "TBD"

        if "opponents" in match and match["opponents"]:
            if len(match["opponents"]) >= 1:
                team1_name = match["opponents"][0].get("opponent", {}).get("name", "TBD")
            if len(match["opponents"]) >= 2:
                team2_name = match["opponents"][1].get("opponent", {}).get("name", "TBD")

        formatted_match = {
            "name": match.get("name", "Матч без названия"),
            "begin_at": match.get("begin_at"),
            "league": match.get("league", {}).get("name", "Неизвестная лига"),
            "tournament": match.get("tournament", {}).get("name", "Неизвестный турнир"),
            "status": match.get("status", "unknown"),
            "results": match.get("results", []),
            "team1": team1_name,
            "team2": team2_name,
        }
        formatted.append(formatted_match)
    return formatted


def generate_site():
    dist = Path("dist")
    dist.mkdir(exist_ok=True)

    today = datetime.now().date()

    periods = {
        "yesterday": (today - timedelta(days=1), today),
        "today": (today, today + timedelta(days=1)),
        "tomorrow": (today + timedelta(days=1), today + timedelta(days=2))
    }

    period_names = {
        "yesterday": "вчера",
        "today": "сегодня",
        "tomorrow": "завтра"
    }

    period_dates = {
        "yesterday": (today - timedelta(days=1)).strftime("%d %B %Y"),
        "today": today.strftime("%d %B %Y"),
        "tomorrow": (today + timedelta(days=1)).strftime("%d %B %Y")
    }

    # Собираем все данные
    all_data = {}

    for period_name, (start, end) in periods.items():
        print(f"\n📅 Загружаем матчи на {period_names[period_name]}...")
        matches = get_matches_with_cache(start, end)
        all_data[period_name] = {
            "name": period_names[period_name],
            "date": period_dates[period_name],
            "matches": format_matches(matches)
        }

        template = env.get_template("matches.html")
        html = template.render(
            title="Киберспортивные матчи",
            description="Расписание киберспортивных матчей на сегодня, вчера и завтра",
            current_year=datetime.now().year,
            data=json.dumps(all_data, ensure_ascii=False),
            api_token=API_TOKEN
        )

        # Сохраняем как index.php для безопасности передачи API токена
        (dist / "index.php").write_text(html, encoding="utf-8")

        htaccess_content = """
    <Files "*.php">
        Order Deny,Allow
        Allow from all
    </Files>

    <IfModule mod_rewrite.c>
        RewriteEngine On
        RewriteCond %{REQUEST_URI} ^/api/
        RewriteCond %{HTTP_REFERER} !^https?://[^/]+/ [NC]
        RewriteRule .* - [F,L]
    </IfModule>
    """
        (dist / ".htaccess").write_text(htaccess_content)

        print("\n" + "=" * 50)
        print("✅ Сайт успешно сгенерирован в папке dist/")
        print("📁 Файл: dist/index.php (PHP файл для безопасного хранения токена)")
        print("🔒 Токен хранится в PHP, не виден в HTML")
        print("=" * 50)


if __name__ == "__main__":
    generate_site()