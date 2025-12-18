<?php

require_once('./intermediate.php');

$entered_animal_name = isset($_POST['keyword']) ? htmlspecialchars($_POST['keyword'], ENT_QUOTES) : null;

if (!$entered_animal_name) {
  header('Location: ./index.php');
    exit;
}

$_animal = searchAnimal($entered_animal_name);

?>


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
    <div class="result-container">
        <div class="result-card">
            <table class="result-table">
                <tr>
                    <td class="result-table__picture" colspan="2">
                      <img src="<?php echo $_animal['image']; ?>" alt="<?php echo $_animal['name']; ?>">
                    </td>
                </tr>
                <tr>
                    <td class="result-table__name-title">名前</td>
                    <td class="result-table__name-content">
                        <?php echo $_animal['name']; ?>
                    </td>
                </tr>
                <tr>
                    <td class="result-table__description-title">説明</td>
                    <td class="result-table__description-content">
                        <?php echo $_animal['description']; ?>
                    </td>
                </tr>
                <tr>
                    <td class="result-table__link" colspan="2">
                        <a href="<?php echo $_animal['link']; ?>" target="_blank">
                          参照先リンク
                        </a>
                    </td>
                </tr>
            </table>
        </div>
    </div>
  </main>
</body>
</html>