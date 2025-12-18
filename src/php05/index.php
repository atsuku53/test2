
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animal Dictionary</title>
    <link rel="stylesheet" href="./css/sanitize.css">
    <link rel="stylesheet" href="./css/common.css">
    <link rel="stylesheet" href="./css/index.css">
</head>
<body>
  <header class="header">
    <div class="header__inner">
      <a class="header__logo" href="./index.php">
        Animal Dictionary
      </a>
    </div>
  </header>
  <main>
    <div class="search-form__container">
        <div class="search-form__card">
            <form class="search-form__box" type="search" action="./result.php" method="post">
              <input class="search-form__input"
              type="text"
              name="keyword"
              placeholder="動物の名前を入力">
              <div class="search-form__button">
                  <button class="search-form__button-submit" type="submit">検索</button>
              </div>
            </form>
        </div>
    </div>
  </main>
</body>
</html>