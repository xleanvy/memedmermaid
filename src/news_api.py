import os
import requests


def fetch_news(country="id", page_size=10):
    """
    Mengambil berita terbaru dari NewsAPI.org.
    """

    api_key = os.getenv("NEWS_API_KEY")

    if not api_key:
        raise ValueError("NEWS_API_KEY belum diatur.")

    url = "https://newsapi.org/v2/top-headlines"

    headers = {
        "X-Api-Key": api_key
    }

    params = {
        "country": country,
        "pageSize": page_size
    }

    try:
        response = requests.get(
            url,
            headers=headers,
            params=params,
            timeout=15
        )

        # Memeriksa status HTTP
        response.raise_for_status()

        # Parsing response JSON
        data = response.json()

        # Memeriksa status dari NewsAPI
        if data.get("status") != "ok":
            raise RuntimeError(
                data.get("message", "Gagal mengambil berita.")
            )

        return data.get("articles", [])

    except requests.exceptions.HTTPError as error:
        raise RuntimeError(
            f"HTTP Error: {error}"
        ) from error

    except requests.exceptions.RequestException as error:
        raise RuntimeError(
            f"Koneksi API gagal: {error}"
        ) from error

    except ValueError as error:
        raise RuntimeError(
            "Response API bukan JSON yang valid."
        ) from error


if __name__ == "__main__":
    try:
        articles = fetch_news()

        for index, article in enumerate(articles, start=1):
            print(f"\nBerita {index}")
            print("Judul:", article.get("title"))
            print("Sumber:", article.get("source", {}).get("name"))
            print("URL:", article.get("url"))

    except (ValueError, RuntimeError) as error:
        print("Error:", error)