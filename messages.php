<!DOCTYPE html>
<html lang="de">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport"
    content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no">
  <title>Document</title>
  <link rel="shortcut icon" href="img/favicon.png" type="image/png">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
  <link rel="stylesheet" href="css/fonts.css">
  <link rel="stylesheet" href="css/icon.css">
  <link href="libs/select2.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  

  <header class="header messages-main__header">
    <div class="container">
      <div class="header-info"> <a class="logo logo_header" href="/"><img class="logo-img d-sm-none"
            src="img/layout/header/logo_m.svg" alt="Suchen Expert"><img class="logo-img d-none d-sm-block"
            src="img/layout/header/logo.svg" alt="Suchen Expert"></a><a
          class="btn-list d-none d-md-flex align-items-center justify-content-center site-btn site-btn_green"
          href="#"><i class="btn-list__icon">+</i> <span class="btn-list__text">Add a listing</span></a>
        <div class="header-user d-flex align-items-center">
          <div class="header-user-notice d-flex align-items-center"><a
              class="header-user-notice__mess d-flex align-items-center"><i class="icon-bell"> </i><span
                class="header-user-notice__mess-count">256</span></a><a
              class="header-user-notice__favorites active d-flex align-items-center"><i class="icon-favorites"></i><span
                class="header-user-notice__favorites-count">452</span></a></div>

          <div class="user-menu hovering">
            <div class="user-menu-toggle hovering-head">
              <div class="d-flex align-items-center pe-2">
                <div class="dropdown-circle rounded-circle rounded-circle-xs overflow-hidden mr-2">
                  <img class="" src="img/layout/header/profile.png" alt="suchen-technology_user-photo">
                </div>
                <span class="user-menu-title transition text-crop text-left">Dendi</span>
              </div>
              <i class="icon-chevron-down"></i>
            </div>

            <div class="user-menu-body">
              <ul class="header-user-list">
                <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i
                      class="icon-goprofile"></i><span class="header-user-list__item-text">Profile</span></a></li>
                <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i
                      class="icon-list"></i><span class="header-user-list__item-text">Listings</span></a></li>
                <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i
                      class="icon-message"></i><span class="header-user-list__item-text">Messages</span></a></li>
                <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i
                      class="icon-bell"></i><span class="header-user-list__item-text">Notifications</span></a></li>
                <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i
                      class="icon-favorites"></i><span class="header-user-list__item-text">Favorites</span></a></li>
                <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i
                      class="icon-file-invoice"></i><span class="header-user-list__item-text">Invoicedata</span></a>
                </li>
                <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i
                      class="icon-gear"></i><span class="header-user-list__item-text">Settings</span></a></li>
                <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i
                      class="icon-exit"></i><span class="header-user-list__item-text">Logout</span></a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="personal-account d-flex">
    <nav id="profile-menu" class="profile-menu">
    <div class="profile-menu__inner">
        <ul class="profile-menu__list d-flex flex-column">
            <li class="profile-menu__item">
                <a href="/pa-profile-person.php" class="profile-menu__link">
                    <span class="icon-goprofile"></span>
                    Profile
                </a>
            </li>
            <li class="profile-menu__item">
                <a href="/pa-listings.php" class="profile-menu__link active">
                    <span class="icon-list"></span>
                    Listings
                </a>
            </li>
            <li class="profile-menu__item">
                <a href="/messages.php" class="profile-menu__link">
                    <span class="icon-message"></span>
                    Messages
                </a>
            </li>
            <li class="profile-menu__item">
                <a href="#" class="profile-menu__link">
                    <span class="icon-bell"></span>
                    Notifications
                </a>
            </li>
            <li class="profile-menu__item">
                <a href="/pa-favorites.php" class="profile-menu__link">
                    <span class="icon-favorites"></span>
                    Favorites
                </a>
            </li>
            <li class="profile-menu__item">
                <a href="/pa-reviews.php" class="profile-menu__link">
                    <span class="icon-star-fat"></span>
                    Reviews
                </a>
            </li>
            <li class="profile-menu__item">
                <a href="#" class="profile-menu__link">
                    <span class="icon-file-invoice"></span>
                    Invoice data
                </a>
            </li>

            <li class="profile-menu__item profile-menu__item--devider">
                <a href="#" class="profile-menu__link">
                    <span class="icon-gear"></span>
                    Settings
                </a>
            </li>

            <li class="profile-menu__item profile-menu__item--devider">
                <a href="#" class="profile-menu__link">
                    <span class="icon-exit"></span>
                    Logout
                </a>
            </li>
        </ul>
    </div>
</nav>

    <div class="personal-account-main w-100">
      <div class="container chat-info d-none">
  <div class="w-100">
    <div class="messages__header messages-header d-flex align-items-center">
      <h2 class="messages-header__title">Messages</h2>
      <div class="messages-header__unread">0</div>
    </div>
    <div class="messages__info messages-info d-flex justify-content-start align-items-start">
      <img class="messages-info__img" alt="illustration" src="img/componets/chats-list/illustration.svg" />
      <div class="messages-info__reasons">
        <p class="messages-info__title">У вас нет ни одной переписки. Возможные причины:</p>
        <ul class="messages-info__list position-relative">
          <li class="messages-info__item">
            <span class="disc"></span>
            Объявление, по которому вы переписывались было удалено автором.
          </li>
          <li class="messages-info__item">
            <span class="disc"></span>
            Найдите интересующее вас объявление и начните переписку
          </li>
          <li class="messages-info__item">
            <span class="disc"></span>
            Если вы автор объявления: значит по вашему объявлению еще никто не написал.
          </li>
        </ul>
        <a class="btn-list d-flex align-items-center justify-content-center site-btn site-btn_green" href="#">
          <i class="btn-list__icon">+</i>
          <span class="btn-list__text">Add a listing</span>
        </a>
      </div>
    </div>
  </div>
</div>
      






<div class="d-none messages-container">
  <div class="messages w-100">

    <div id="messages-header" class="messages__header messages-header d-flex">
      <!-- Inside chat don't show with class mobile -->
      <div class="messages-header__block bordered paddings col d-flex align-items-center w-chats-list">
        <h2 class="messages-header__title">Messages</h2>
        <div class="messages-header__unread">0</div>
      </div>
      
      <!-- mobile -->
      <div class="messages-header__mobile mobile">
        <a id="back-from-messages" href="#" class="d-flex align-items-center">
          <span class="icon-arrow-left"></span>
        </a>
        <h2 class="messages-header__title">Messages</h2>
        <div class="messages-header__unread">425</div>
      </div>
      <!-- mobile -->
      <div class="messanger-header mobile  col">
        <div class="position-relative messanger-header__avatar">
          <span class="messanger-header__tag tag-green">
            Found
          </span>
          <img class="messanger-header__avatar messanger-header__avatar-img" src="img/componets/chats-list/avatar-1.png" alt="Lorem">
          <div class="chats-item__avatar-disabled position-absolute top-0 left-0 w-100 h-100">
            <span class="icon-ban"></span>
          </div>
        </div>
        <div class="messanger-header__info col">
          <div class="messanger-header__top d-flex justify-content-between align-items-center">
            <div>
              <p class="messanger-header__title">Täglich werden bis zu 27 Contai</p>

              <div class='d-flex align-items-center'>
                <img class="messanger-header__person-avatar" src="img/componets/chats-list/person-1.png" alt="">
                <p class="messanger-header__person-name">Eryk Kliain</p>
              </div>
            </div>
            <div class="d-flex align-items-center flex-column flex-lg-row">
              <p class="messanger-header__count order-2 order-lg-1">10 of 10</p>
              <div class="position-relative order-1 order-lg-2 messanger-header__menu-wrap">
                <button type="button" class="messanger-header__btn">
                  <div class="dots">
                    <div></div>
                    <div></div>
                    <div></div>
                  </div>
                </button>
                <div class="messanger-header__menu">
                  <ul class="messanger-header__menu-list">
                    <li class="messanger-header__menu-item">
                      <a href="#" class="messanger-header__menu-link">
                        <span class="icon-goprofile"></span>
                        Перейти в профиль
                      </a>
                    </li>
                    <li class="messanger-header__menu-item">
                      <button class="messanger-header__menu-link">
                        <span class="icon-complaints"><span class="path1"></span><span class="path2"></span><span class="path3"></span></span>
                        Пожаловаться
                      </button>
                    </li>
                    <li class="messanger-header__menu-item">
                      <button id="block-btn" class="messanger-header__menu-link">
                        <span class="icon-lock-error"></span>
                        Заблокировать чат
                      </button>
                    </li>
                    <li class="messanger-header__menu-item">
                      <button class="messanger-header__menu-link" data-bs-toggle="modal" data-bs-target="#delete-chat-modal">
                        <span class="icon-trash"></span>
                        Удалить чат
                      </button>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
    </div>

    <div class="chat-container d-flex">
      <!-- mobile -->
      <ul class="messages__chats-list chats-list w-chats-list">

        
        
        
<li class="chats-list__item chats-item disabled">
  <a href="#" class="chats-item__link deactivated d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar ">
      <span class="chats-item__tag tag-blue">
        Deleted
      </span>
      <img class="chats-item__avatar chats-item__avatar-img" src="img/componets/chats-list/avatar-2.png" alt="Täglich werden bis zu 27...">
      <div
        class="chats-item__avatar-disabled position-absolute top-0 left-0 w-100 h-100 d-flex align-items-center justify-content-center">
        <span class="icon-ban"></span>
      </div>
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Täglich werden bis zu 27...
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        
        <p class="chats-item__person-name text-crop">User deleted</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Деактивировано, но чат...
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
          <span class="icon-double-check"></span>
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>

  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item disabled">
  <a href="#" class="chats-item__link deactivated d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar ">
      <span class="chats-item__tag tag-blue">
        Deleted
      </span>
      <img class="chats-item__avatar chats-item__avatar-img" src="img/componets/chats-list/avatar-2.png" alt="Täglich werden bis zu 27...">
      <div
        class="chats-item__avatar-disabled position-absolute top-0 left-0 w-100 h-100 d-flex align-items-center justify-content-center">
        <span class="icon-ban"></span>
      </div>
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Täglich werden bis zu 27...
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-2.png" alt="Diana">
        
        <p class="chats-item__person-name text-crop">Diana</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Деактивировано, но чат...
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
          <span class="icon-double-check"></span>
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>

  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Dienstleistungen
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          
          <div class="faq-wrap hovering">
            <div class="faq-info hovering-block">моё объявление</div>
            <i class="hovering-head icon-ad"></i>
          </div>
          

          
          <div class="messages-header__unread">5</div>
          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <div class="chats-item__message-file d-flex align-items-center">
          <img src="img/componets/chats-list/avatar-1.png" alt="png"><img src="img/componets/chats-list/avatar-1.png" alt="png"><img src="img/componets/chats-list/avatar-1.png" alt="png"><img src="img/componets/chats-list/avatar-1.png" alt="png"><p>4 file</p>
        </div>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
          <span class="icon-double-check"></span>
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Lost
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          
          <div class="faq-wrap hovering">
            <div class="faq-info hovering-block">моё объявление</div>
            <i class="hovering-head icon-ad"></i>
          </div>
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Вид сообщения, если не я и далее идет очень длинный текст, который дожен быть скрыт
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item disabled">
  <a href="#" class="chats-item__link deactivated d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar ">
      <span class="chats-item__tag tag-blue">
        Lost
      </span>
      <img class="chats-item__avatar chats-item__avatar-img" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
      <div
        class="chats-item__avatar-disabled position-absolute top-0 left-0 w-100 h-100 d-flex align-items-center justify-content-center">
        <span class="icon-ban"></span>
      </div>
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Деактивировано, но чат...
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>

  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item position-relative">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative blocked">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Lost
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Вид сообщения, если не я и далее идет очень длинный текст, который дожен быть скрыт
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
  <span class="icon-lock-error"></span>
</li>

        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-orange">
        Give away
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title">
          Iphone 13 PRO
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
          <div class="messages-header__unread">10</div>
          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-center">
        <form class="chats-item__rating-form star-rating d-flex align-items-center">
          <div class="rating d-flex align-items-center">
            <input type="radio" name="chat-star" id="star-1" value="1" checked>
            <input type="radio" name="chat-star" id="star-2" value="2">
            <input type="radio" name="chat-star" id="star-3" value="3">
            <input type="radio" name="chat-star" id="star-4" value="4">
            <input type="radio" name="chat-star" id="star-5" value="5">
            <label for="star-1" class="icon-star-light"></label>
            <label for="star-2" class="icon-star-light"></label>
            <label for="star-3" class="icon-star-light"></label>
            <label for="star-4" class="icon-star-light"></label>
            <label for="star-5" class="icon-star-light"></label>
          </div>
          <span class="star-rating__inscription">Оценить пользователя</span>
        </form>

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>


        
        
        
        <li class="chats-list__item chats-item"><img src="img/componets/chats-list/ad.png" alt="ad" width="100%"></li>
        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Lost
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Вид сообщения, если не я и далее идет очень длинный текст, который дожен быть скрыт
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Lost
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Вид сообщения, если не я и далее идет очень длинный текст, который дожен быть скрыт
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Lost
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Вид сообщения, если не я и далее идет очень длинный текст, который дожен быть скрыт
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Lost
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Вид сообщения, если не я и далее идет очень длинный текст, который дожен быть скрыт
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Lost
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Вид сообщения, если не я и далее идет очень длинный текст, который дожен быть скрыт
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Lost
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Вид сообщения, если не я и далее идет очень длинный текст, который дожен быть скрыт
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Lost
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Вид сообщения, если не я и далее идет очень длинный текст, который дожен быть скрыт
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Lost
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Вид сообщения, если не я и далее идет очень длинный текст, который дожен быть скрыт
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Lost
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Вид сообщения, если не я и далее идет очень длинный текст, который дожен быть скрыт
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>

        
        
        
        
<li class="chats-list__item chats-item">
  <a href="#" class="chats-item__link d-flex align-items-stretch position-relative">

    <!-- Картинка с тегом -->
    <div class="position-relative chats-item__avatar">
      <span class="chats-item__tag tag-red">
        Lost
      </span>
      <img class="chats-item__avatar" src="img/componets/chats-list/avatar-1.png" alt="Iphone 13 PRO">
    </div>
    <!-- Картинка с тегом -->

    <div class="chats-item__info chat-info">
      <!-- Название чата с информацией -->
      <div class="d-flex align-items-center justify-content-between">
        <p class="chats-item__title text-crop">
          Iphone 13 PRO И очень длинное название которое должно быть обрезано
        </p>
        <div class="chats-item__announcement d-flex align-items-center">
          

          
        </div>
      </div>
      <!-- Название чата с информацией -->

      <!-- Информация о человеке -->
      <div class='d-flex align-items-center'>
        <img class="chats-item__person-avatar" src="img/componets/chats-list/person-1.png" alt="Hanna">
        <p class="chats-item__person-name text-crop">Hanna</p>
      </div>
      <!-- Информация о человеке -->

      <!-- Контент сообщения с информацией -->
      <div class="d-flex justify-content-between align-items-start">
        
        <p class="chats-item__message-text text-crop">
          Вид сообщения, если не я и далее идет очень длинный текст, который дожен быть скрыт
        </p>
        

        <div class="chats-item__message-info d-flex align-items-center">
          18:43
          
        </div>
      </div>
      <!-- Контент сообщения с информацией -->
    </div>
  </a>
</li>

        
        
        <button type="button" class="messages__scroll-btn" id="scroll-chats-list">
          <span class="icon-arrow-up"></span>
        </button>
      </ul>



      


<!-- mobile -->
<div class="mobile messanger bg position-relative">
  <div class="messanger__empty empty d-none align-items-center flex-column">
    <img src="img/componets/chats-list/illustration.svg" alt="illustration" class="empty__illustration">
    <p class="empty__info">Выбертие, кому хотели бы написать</p>
  </div>
  <div class="messanger__chat d-none">
    <ul class="messanger__messages d-flex flex-column gap-3">
      <div class="messanger__message me">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content image-message images-2">
            <div class="messanger-files">
              <div class="messanger-files-wrap">
                <img class="file-carousel-modal wide" src="img/componets/messanger/image-2.png" target="_blank">
                <img class="file-carousel-modal" src="img/componets/messanger/image-4.png" target="_blank">
                <img class="file-carousel-modal" src="img/componets/messanger/image.png" target="_blank">
              </div>
              <a class="messanger-files__file" href="">
                <img src="img/componets/messanger/pdf.svg" alt="pdf">
                <p>politics.pdf</p>
              </a>
              <div class="messanger-files-wrap">
                <img class="file-carousel-modal" src="img/componets/messanger/image.png" target="_blank">
                <img class="file-carousel-modal" src="img/componets/messanger/image-3.png" target="_blank">
                <img class="file-carousel-modal" src="img/componets/messanger/image-2.png" target="_blank">
                <img class="file-carousel-modal" src="img/componets/messanger/image.png" target="_blank">
              </div>
              <a class="messanger-files__file" href="">
                <img src="img/componets/messanger/pdf.svg" alt="pdf">
                <p>politics.pdf</p>
              </a>
              <div class="messanger-files-wrap">
                <img class="file-carousel-modal wide" src="img/componets/messanger/image.png" target="_blank">
              </div>
              <div class="messanger-files-wrap">
                <img class="file-carousel-modal wide" src="img/componets/messanger/image.png" target="_blank">
                <img class="file-carousel-modal" src="img/componets/messanger/image.png" target="_blank">
                <img class="file-carousel-modal" src="img/componets/messanger/image-2.png" target="_blank">
                <img class="file-carousel-modal" src="img/componets/messanger/image-3.png" target="_blank">
                <img class="file-carousel-modal" src="img/componets/messanger/image-4.png" target="_blank">
              </div>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Veniam deserunt eveniet cum, eligendi, maxime, eaque magni consequatur expedita sapiente odio beatae blanditiis! Quis sapiente, molestiae repudiandae exercitationem voluptates tempore vero?</p>
            </div>
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">08.05.2023 16:31</span>
      </div>
      
      
      <li class="messanger__message ">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content    images-">
            Сделала меню управления чатом. В списке чатов сделала тринывааа состояния: Текст сообщения, которое не прочитано...
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          09.02.2023 20:30
        </span>
      </li>
      
      
      
      <li class="messanger__message me">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content  me  images-">
            Сообщения, которое прочитано...
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          <span class="icon-double-check"></span>
          
          09.02.2023 20:30
        </span>
      </li>
      
      
      
      <li>
        <div class="messanger__time d-flex align-items-center justify-content-center">
          <div class="line"></div>
          <p>Сегодня</p>
          <div class="line"></div>
        </div>
      </li>
      
      
      
      <li class="messanger__message ">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content    images-">
            Ок, спасибо!
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          21:15
        </span>
      </li>
      
      
      
      <li class="messanger__message me">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content  me  images-">
            Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim. 
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          <span class="icon-double-check"></span>
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message ">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content   image-message images-2">
            <img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo">
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message me">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content  me image-message images-1">
            <img src="img/componets/messanger/image.png" alt="photo">
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          <span class="icon-double-check"></span>
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message ">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content   image-message images-3">
            <img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo">
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message me">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content  me image-message images-4">
            <img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo">
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          <span class="icon-double-check"></span>
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message ">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content   image-message images-1">
            <img src="img/componets/messanger/image.png" alt="photo">
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message me">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content  me image-message images-3">
            <img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo">
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          <span class="icon-double-check"></span>
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message ">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content   image-message images-4">
            <img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo">
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message ">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content with-text  image-message images-1">
            <img src="img/componets/messanger/image.png" alt="photo"><p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor.</p>
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message me">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content with-text me image-message images-2">
            <img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo"><p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor.</p>
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          <span class="icon-double-check"></span>
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message ">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content with-text  image-message images-3">
            <img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo"><p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor.</p>
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message me">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content with-text me image-message images-4">
            <img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo"><img src="img/componets/messanger/image.png" alt="photo"><p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor.</p>
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          <span class="icon-double-check"></span>
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message me">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar messanger__message-logo" src="img/componets/chats-list/mes.svg" alt="avatar">
          <form class="messanger__rating-form rating-form">
            <div class="rating-form__close"><i class="icon-close-big"></i></div>
            <h3 class="rating-form__title">
              Как вы оцениваете пользователя Eryk Kliain?
            </h3>
            <div class="rating d-flex align-items-center align-self-center">
              <input type="radio" name="star" id="star-6" value="1">
              <input type="radio" name="star" id="star-7" value="2">
              <input type="radio" name="star" id="star-8" value="3">
              <input type="radio" name="star" id="star-9" value="4">
              <input type="radio" name="star" id="star-10" value="5">
              <label for="star-6" class="icon-star-light"></label>
              <label for="star-7" class="icon-star-light"></label>
              <label for="star-8" class="icon-star-light"></label>
              <label for="star-9" class="icon-star-light"></label>
              <label for="star-10" class="icon-star-light"></label>
            </div>
            <p class="rating-form__text"></p>
            <label for="rating-input-label" class="rating-form__label">Напишите отзыв</label>
            <div class="position-relative rating-form__textarea">
              <div class="rating-form__textarea-corner d-flex align-items-center gap-1">
                <span class="message-length">Макс. длина 100 символов</span>
                <span class="icon-textarea"></span>
              </div>
              <textarea class="rating-form__textarea-input" name="textfield" id="rating-input-label" placeholder="Ваш отзыв"></textarea>
            </div>
            <span class="length-info"></span>
            <button id="send-rating-btn" type="submit" class="rating-form__btn">
              Отправить
            </button>
          </form>
        </div>
      </li>
      
      
      
      <li class="messanger__message me">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content  me  images-">
            <div class="messanger-files"><div class="messanger-files__file"><img src="img/componets/messanger/pdf.svg" alt="pdf"><p>File</p></div></div>
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          <span class="icon-double-check"></span>
          
          22:40
        </span>
      </li>
      
      
      
      <li class="messanger__message ">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content    images-">
            <div class="messanger-files"><div class="messanger-files__file"><img src="img/componets/messanger/pdf.svg" alt="pdf"><p>File</p></div><div class="messanger-files__file"><img src="img/componets/messanger/pdf.svg" alt="pdf"><p>File</p></div></div>
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          
          22:40
        </span>
      </li>
      
      
      <li class="messanger__message me">
        <div class="messanger__message-block">
          <div class="messanger__message-avatar">
            <div class="avatar-text avatar-text--small" style="background-color: #3498db; color: #fff; font-size: 14px">
    <span>STG</span>
</div>
          </div>
          <div class="messanger__message-content me with-text">
            Hello
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">
          22:40
        </span>
      </li>
      <div class="messanger__message me">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content image-message images-2">
            <div class="messanger-files">
              <p>Lorem</p>
            </div>
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">08.05.2023 16:31</span>
      </div>
      <div class="messanger__message me">
        <div class="messanger__message-block">
          <img class="messanger__message-avatar" src="img/componets/chats-list/person-1.png" alt="avatar">
          <div class="messanger__message-content image-message images-2">
            <div class="messanger-files">
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus eveniet laboriosam commodi rerum nesciunt possimus accusamus nam quia deserunt, unde aut sapiente a molestiae, dignissimos quidem quas iste at id.</p>
            </div>
          </div>
        </div>
        <span class="messanger__message-time d-flex align-items-center">08.05.2023 16:31</span>
      </div>
    </ul>
    <form action="#" class="messanger__form messanger-form w-100 padding show">
      <div class="align-items-center d-flex messanger-form__inputs">
        <label class="with-preview">
          <span class="icon-paperclip"></span>
          <input class="d-none" type="file">
        </label>
        <div class="col d-flex flex-column">
          
          <div class="messanger-form__preview">
            <div>
              <span class="icon-close-big"></span>
              <img src="img/componets/chats-list/avatar-1.png" alt="avatar-1.png">
            </div>
            <div>
              <span class="icon-close-big"></span>
              <img src="img/componets/chats-list/avatar-1.png" alt="avatar-1.png">
            </div>
            <div class="messanger-form__preview-loader">
              <span class="icon-close-big"></span>
              <img src="img/componets/messanger/loader.svg" alt="loader">
            </div>
            <div class="messanger-form__preview-loader">
              <span class="icon-close-big"></span>
              <img src="img/componets/messanger/loader.svg" alt="loader">
            </div>
          </div>
          
          <div class="d-flex align-items-center justify-content-between mb-2">
            <label class="mobile with-preview">
              <span class="icon-paperclip"></span>
              <input class="d-none" type="file">
            </label>
            <div class="messanger-form__block mobile mt-2">
              <p class="messanger-form__privacy">допустимый формат: *.jpg, *.png, *.pdf</p>
              <p class="messanger-form__privacy ">
                <span class="icon-lock"></span>
                Зашифрованное соединение
              </p>
            </div>
          </div>
          <div class="col position-relative">
            <input class="messanger-form__input-text" type="text" placeholder="Напишите сообщение">
            <button class="messanger-form__btn-send d-flex align-items-center justify-content-center" type="submit">
              <span class="icon-paper-plane d-none"></span>
              <span class="icon-send">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M13.5285 1.63495C13.2355 1.33414 12.8017 1.22207 12.3972 1.34004L2.96562 4.08273C2.53889 4.20128 2.23642 4.54161 2.15494 4.97396C2.0717 5.41397 2.36245 5.97253 2.74229 6.2061L5.69135 8.01864C5.99382 8.20443 6.38421 8.15784 6.63451 7.90539L10.0115 4.5074C10.1815 4.33046 10.4628 4.33046 10.6328 4.5074C10.8028 4.67845 10.8028 4.95567 10.6328 5.13262L7.24999 8.5312C6.99911 8.78305 6.95222 9.17529 7.13686 9.47964L8.93877 12.4583C9.1498 12.8122 9.51323 13.0127 9.91183 13.0127C9.95872 13.0127 10.0115 13.0127 10.0584 13.0068C10.5156 12.9478 10.879 12.6352 11.0138 12.1928L13.8099 2.77332C13.933 2.37223 13.8216 1.93576 13.5285 1.63495Z" fill="currentColor" />
                </svg>
              </span>
            </button>
          </div>
        </div>
      </div>
      <div class="messanger-form__block mt-2">
        <p class="messanger-form__privacy">допустимый формат: *.jpg, *.png, *.pdf</p>
        <p class="messanger-form__privacy ">
          <span class="icon-lock"></span>
          Зашифрованное соединение
        </p>
      </div>

    </form>
  </div>
</div>

<!-- <p class="messanger-form__privacy d-flex align-items-center align-self-end mt-2 gap-1 justify-content-end">
        <span class="icon-lock"></span>
        Зашифрованное соединение
      </p> -->

    </div>

  </div>
</div>

      <div class="messages-modal">
        <div id="close-messages-backdrop" class="messages-modal__backdrop"></div>
        <div class="messages-modal__message d-flex align-items-center justify-content-center flex-column positon-relative">
          <button class="messages-modal__close-btn">
            <span id="close-messages-icon" class="icon-close-big"></span>
          </button>
          <p class="messages-modal__text">За один раз можно прикрепить не более 4 изображений</p>
          <button id="close-messages-btn" class="messages-modal__btn">Ясно, понятно</button>
        </div>
      </div>

      <!--Подтвердить удаление-->
      <div class="messages-modal-delate modal fade"
           id="delete-chat-modal"
           data-bs-keyboard="false"
           tabindex="-1"
           aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content modal-dialog-content ">
            <h2 class="modal-title modal-title__user modal-title__code">
              <i class="icon icon-exclamation"></i>
              Are you sure?
            </h2>
            <div class="modal-text">Once deleted, you will not be able to recover this imaginary file!</div>

            <div class="modal__btn-group">
              <button class="btn-primary" data-bs-dismiss="modal">Cancel</button>
              <button class="btn-primary btn-primary__transparent-red" data-bs-dismiss="modal">Ok</button>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>



  <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.1.min.js"
    integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script src="libs/daterangepicker.js"></script>
  <script src="https://cdn.ckeditor.com/ckeditor5/37.1.0/classic/ckeditor.js"></script>
  <script src="libs/bootstrap.bundle.min.js"></script>
  <script src="libs/select2.min.js"></script>
  <script src="js/start.js"></script>
  <script src="js/privacy.js"></script>
  <script src="js/messanger.js"></script>
  <script src="js/form-reg.js"></script>
  <script src="js/confirm.js"></script>
  <script src="js/cookie.js"></script>
  <script src="js/pa-listings.js"></script>
  <script src="js/pa-profile.js"></script>
  <script src="js/post.js"></script>
  <script src="js/home.js"></script>
  <script src="js/params.js"></script>
  <script src="js/notifications.js"></script>
  <script src="js/legallinfo.js"></script>
  <script src="js/collaps.js"></script>
  <script src="js/calendar.js"></script>
  <script src="js/listing.js"></script>
  <script src="js/switch.js"></script>
  <script src="js/filter.js"></script>
  <script src="js/create.js"></script>
  <script src="js/preview.js"></script>
  <script src="js/career.js"></script>
  <script src="js/test.js"></script>
  <script src="js/script.js"></script>

  
  

  <div>
    
    <div class="location modal" id="location_modal">
	<div class="container modal-dialog modal-map" role="document">
		<div class="location-wrapper modal-content">
			<div class="form-location" id="location_form">
				<form class="form-location-info form-js" action="#">
					<div class="form-location-head">
						<h2 class="form-location__title">Выберите область поиска</h2>
						<div class="form-location__text">Поставьте маркер на карте чтобы выбрать область поиска</div>
						<button class="modal-close-btn" type="button" data-bs-dismiss="modal" aria-label="Close"><i
								class="icon-close-big"></i></button>
					</div>
					<div class="form-location__block form-location__block_green form-js">
						<div class="field-wrapper input-js-wrap">
							<i class="icon-x-mark-light icon-js"><span class="path1"></span><span class="path2"></span><span
									class="path3"></span></i>
							<input class="form-location__town-field form-field-textfield input-js" type="text"
								placeholder="Город или адрес">
						</div>
						<div
							class="form-location__radius field-wrapper d-none d-md-flex align-items-center justify-content-between">
							<span class="form-location__radius-title">Радиус поиска:</span>
							<div class="form-location__radius-field">
								10,7 км
								<!-- <input class="form-location__radius-field" type="text" name="input_radius" id="input_radius" max="500" value="100" onchange="input_range.value = input_radius.value"> -->
							</div>
						</div>
						<div class="d-none d-md-flex form-location__range">
							<!-- <input oninput="input_radius.value = input_range.value" class="form-control-range" type="range" min="100" max="500" value="100" id="input_range" step="50" onchange="input_radius.value = input_range.value" name="input_range"> -->
							<input class="form-control-range" type="range" min="100" max="500" value="100" id="input_range" step="50"
								name="input_range">
						</div>
						<div class="form-location__range-text d-none d-md-flex align-items-center justify-content-between">
							<span>100м</span><span>50км</span>
						</div>
					</div>
					<div class="form-location__block form-location__block_select d-none d-md-block">
						<div class="form-location__area">
							<div class="form-location__area-title">Область поиска</div>
							<div class="form-check d-flex align-items-center">
								<input class="form-check-input" type="radio" name="location_filter" id="for_index" checked>
								<label class="form-location__area-label form-check-label" for="for_index">Только по
									индексу</label>
							</div>
							<div class="form-location__text form-location__text_area">В этом случае будут показаны объявления,
								находящиеся в зоне действия индекса.</div>
							<div class="form-check d-flex align-items-center">
								<input class="form-check-input" type="radio" name="location_filter" id="for_town">
								<label class="form-location__area-label form-check-label" for="for_town">По всему городу</label>
							</div>
						</div>
						<div class="form-location__selected">
							<div class="form-location__selected-title">
								<div class="d-flex align-items-center"> <i class="icon-location"> </i><span
										class="form-location__selected-text">Выбранное местоположение:</span></div><span
									class="form-location__selected-value">Местоположение не выбрано</span>
							</div>
						</div>
					</div>
					<div class="form-location__block form-location__block_grey d-none d-md-block">
						<div class="form-location__text form-location__text-bottom">Минимальная зона поиска - это все объекты
							с одинаковым индексом + 100 метров.</div>
						<input class="form-location__btn site-btn site-btn_green" type="submit" value="Выбрать"><a
							class="form-location__cancel d-flex align-items-center justify-content-center"><i class="icon-close">
							</i><span class="form-location__cancel-text">Сбросить область
								поиска</span></a>
					</div>
				</form>
				<div class="location-map"><img class="location-map-img" src="img/layout/popups/map.jpg" alt="Карта">
					<div class="form-location__block form-location__block_inner d-md-none">
						<!-- <div class="form-location__text form-location__text-bottom">Минимальная зона поиска - это все
							объекты с одинаковым индексом + 100 метров.</div> -->
						<button class="form-location__btn site-btn site-btn_green" type="submit">Выбрать</button>
						<a class="dashed-icon dashed-icon-blackDark ">
							<i class="icon-close"> </i>
							<span class="">Сбросить область поиска</span>
						</a>
					</div>
					<button class="map-btn map-btn_params d-md-none d-flex align-items-center justify-content-center"
						data-bs-toggle="collapse" data-bs-target="#map-params" aria-controls="map-params" aria-expanded="false"
						aria-label="Параметры поиска"><i class="icon-filter"></i><span class="location-params__text">Параметры
							поиска</span></button>
					<form class="map-params collapse" action="#" id="map-params" data-bs-dismiss="map-params">
						<div class="form-location__block">
							<div class="form-location__radius d-flex align-items-center justify-content-between"> <span
									class="form-location__radius-title">Радиус поиска</span>
								<div class="form-location__radius-field">
									10,7 км
									<!-- <input class="form-location__radius-field" type="text" name="input_radius" id="input_radius" max="500" value="100" onchange="input_range.value = input_radius.value"> -->
								</div>
							</div>
							<div class="form-location__range">
								<!-- <input oninput="input_radius_mob.value = input_range_mob.value" class="form-control-range" type="range" min="100" max="500" value="100" id="input_range_mob" step="50" onchange="input_radius_mob.value = input_range_mob.value" name="input_range"> -->
								<input class="form-control-range" type="range" min="100" max="500" value="100" id="input_range_mob"
									step="50" name="input_range">
							</div>
							<div class="form-location__range-text d-flex align-items-center justify-content-between">
								<span>100м</span><span>50км</span>
							</div>
						</div>
						<div class="form-location__block form-location__block_select">
							<div class="form-location__area">
								<div class="form-location__area-title">Область поиска</div>
								<div class="form-check d-flex align-items-center">
									<input class="form-check-input" type="radio" name="location_filter" id="for_index2" checked>
									<label class="form-location__area-label form-check-label" for="for_index2">Только по
										индексу</label>
								</div>
								<div class="form-location__text form-location__text_area">В этом случае будут показаны объявления,
									находящиеся в зоне действия индекса.</div>
								<div class="form-check d-flex align-items-center">
									<input class="form-check-input" type="radio" name="location_filter" id="for_town2">
									<label class="form-location__area-label form-check-label" for="for_town2">По всему
										городу</label>
								</div>
							</div>
							<div class="form-location__selected">
								<div class="form-location__selected-title">
									<div class="d-flex align-items-center"> <i class="icon-location"> </i><span
											class="form-location__selected-text">Выбранное местоположение:</span></div><span
										class="form-location__selected-value">Местоположение не выбрано</span>
								</div>
							</div>
						</div>
					</form>
					<button class="map-btn map-btn_there d-flex align-items-center justify-content-center"> <i
							class="icon-location-crosshairs"></i><span class="location-there__text d-none d-md-block">Моё
							местоположение</span></button>
				</div>
			</div>
		</div>
	</div>
</div>


<div class="modal fade disclosure-delete-modal" id="deldisclosure" tabindex="-1" aria-labelledby="deldisclosure"
	aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content modal-content_disclosure-delete">
			<button class="modal-close-btn" type="button" data-bs-dismiss="modal" aria-label="Close"><i
					class="icon-close-big"></i></button>
			<div class="card-delete-text">
				<p>Вы уверены, что хотите удалить объявление?</p>
				<p>Вся информация будет удалена без возможности восстановления.</p>
			</div><a class="card-delete-btn site-btn site-btn_green">Удалить объявление</a><a
				class="card-delete-cancel-btn"><span class="dashed-text">Отменить удаление</span></a>
		</div>
	</div>
</div>


<div class="modal-authorization modal fade" id="authorizationModal" tabindex="-1" aria-hidden="false">
	<div class="form-reg modal-dialog modal-login">
		<div class="modal-content modal-dialog-content">
			<button class="modal-close-btn" type="button" data-bs-dismiss="modal" aria-label="Close">
				<i class="icon-close-big"></i>
			</button>
			<img class="modal-logo" src="img/layout/header/logo_m.svg" alt="Suchen Expert">
			<h2 class="modal-title">Вход</h2>
			<form class="form-js" action="#">
				<div class="form-reg__row">
					<div class="form-reg__col">
						<div class="form-reg__name">E-mail</div>
						<div class="form-reg__input input-js-wrap valid active">
							<div>
								<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
										class="path2"></span><span class="path3"></span></i>
								<input class="input-js" type="text" placeholder="Введите e-mail" name="add_title" maxlength="75"
									required="">
							</div>
							<div class="form-reg__input-error validation-message">Пожалуйста, введите E-mail</div>
						</div>
					</div>
					<div class="form-reg__col">
						<div class="form-reg__name">Пароль</div>
						<div class="form-reg__input input-js-wrap form-reg__input-password">
							<div>
								<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
										class="path2"></span><span class="path3"></span></i>
								<input class="inputPsw input-js" type="password" placeholder="Укажите пароль" name="password"
									maxlength="75" required="">
								<div class="form-reg__input-view">
									<i class="form-reg__input-icon btnView icon-eye"></i>
								</div>
							</div>
							<div class="form-reg__input-error">Пожалуйста, введите пароль</div>
						</div>
					</div>
				</div>
				<button class="form-reg__link" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Забыли
					пароль?</button>
				<div class="captcha-wrapper"></div>
				<button class="form-reg__button btn-primary w-100" type="submit" value="Войти">Войти</button>
				<div class="form-reg__or">Или</div>
				<button class="form-reg__user" data-bs-toggle="modal" data-bs-target="#createAccountModal">
					<i class="icon-goprofile"></i>
					<span class="form-reg__user-text">Создать учётную запись</span>
				</button>
				<a class="form-reg__create" href="#">
					<i class="icon-team"></i>
					<span class="form-reg__create-text">Создать корпоративный аккаунт</span>
				</a>
			</form>
		</div>
	</div>
</div>


<div class="modal-authorization modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModal"
	aria-hidden="false">
	<div class="form-reg modal-dialog modal-login">
		<div class="modal-content modal-dialog-content modal-content_authorization">
			<button class="modal-close-btn" type="button" data-bs-dismiss="modal" aria-label="Close">
				<i class="icon-close-big"></i>
			</button>
			<h2 class="modal-title modal-title__user modal-title__code">Запросить код восстановления</h2>
			<div class="modal-text">Введите сой адрес электронной почты, чтобы получить новый код восстановления
				пароля</div>
			<form class="form-js" action="#">
				<div class="form-reg__row">
					<div class="form-reg__col">
						<div class="form-reg__name">E-mail</div>
						<div class="form-reg__input input-js-wrap valid active">
							<div>
								<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
										class="path2"></span><span class="path3"></span></i>
								<input class="input-js" type="text" placeholder="Введите e-mail" name="add_title" maxlength="75"
									required="">
							</div>
							<div class="form-reg__input-error validation-message">Пожалуйста, введите e-mail</div>
						</div>
					</div>
				</div>
				<div class="captcha-wrapper"></div>
				<button class="form-reg__button btn-primary w-100" type="submit" value="Отправить код">Отправить код</button>
				<div class="form-reg__or">Или</div>
				<button class="form-reg__user" data-bs-toggle="modal" data-bs-target="#createAccountModal">
					<span class="form-reg__user-text">Войти</span>
				</button>
				<a class="form-reg__create" href="#">
					<i class="icon-team"></i>
					<span class="form-reg__create-text">Создать корпоративный аккаунт</span>
				</a>
			</form>
		</div>
	</div>
</div>

<div class="modal-authorization modal fade" id="createAccountModal" tabindex="-1" aria-labelledby="createAccountModal"
	aria-hidden="false">
	<div class="form-reg modal-dialog modal-login">
		<div class="modal-content modal-dialog-content modal-content_authorization">
			<button class="modal-close-btn" type="button" data-bs-dismiss="modal" aria-label="Close">
				<i class="icon-close-big"></i>
			</button>
			<h2 class="modal-title modal-title__user">Создать учетную запись</h2>
			<form class="form-js" action="#">
				<div class="form-reg__row">
					<div class="form-reg__col">
						<div class="form-reg__name">Имя</div>
						<div class="form-reg__input input-js-wrap valid active">
							<div>
								<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
										class="path2"></span><span class="path3"></span></i>
								<input class="input-js" type="text" placeholder="Введите имя" name="add_title" maxlength="75"
									required="">
							</div>
							<div class="form-reg__input-error validation-message">Пожалуйста, введите имя пользователя</div>
						</div>
					</div>

					<div class="form-reg__col">
						<div class="form-reg__name">E-mail</div>
						<div class="form-reg__input input-js-wrap">
							<div>
								<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
										class="path2"></span><span class="path3"></span></i>
								<input class="input-js" type="text" placeholder="Введите e-mail" name="add_title" maxlength="75"
									required="">
							</div>
							<div class="form-reg__input-error">Пожалуйста, введите e-mail</div>
						</div>
					</div>

					<div class="form-reg__col">
						<div class="form-reg__name">Пароль</div>
						<div class="form-reg__input input-js-wrap form-reg__input-password">
							<div>
								<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
										class="path2"></span><span class="path3"></span></i>
								<input class="input-js inputPsw" type="password" placeholder="Укажите пароль" name="password"
									maxlength="75" required="">
								<div class="form-reg__input-view ">
									<i class="form-reg__input-icon btnView icon-eye"></i>
								</div>
							</div>
							<div class="form-reg__input-error">Пожалуйста, введите пароль</div>
						</div>
					</div>
				</div>

				<div class="form-reg__policy-wrap">
					<input class="checkbox-js form-field__check form-check-input" type="checkbox" id="check_privacy"
						name="check_privacy">
					<label class="form-field__label-check" for="check_privacy">Да, я принимаю <a class="form-field__label-link"
							href="/Home/Agreements">положения и условия</a>, а также <a class="form-field__label-link"
							href="/Home/Privacy">политику конфиденциальности</a>. </label>
				</div>
				<div class="captcha-wrapper"></div>
				<button class="form-reg__button btn-primary w-100" type="submit" value="Войти"
					disabled>Зарегистрироваться</button>
				<div class="form-reg__or">Или</div>
				<button class="form-reg__user" data-bs-toggle="modal" data-bs-target="#createAccountModal">
					<i class="icon-goprofile"></i>
					<span class="form-reg__user-text">Создать учётную запись</span>
				</button>
				<a class="form-reg__create" href="#">
					<i class="icon-team"></i>
					<span class="form-reg__create-text">Создать корпоративный аккаунт</span>
				</a>
			</form>
		</div>
	</div>
</div>

<div class="cookie modal fade" id="showCookieInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
	aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content modal-dialog-content ">
			<div class="modal__header">
				<img class="modal__header-logo" src="img/layout/header/logo_m.svg" alt="suchen expert">
				<h2 class="modal__header-title">Мы используем файлы cookie</h2>
			</div>

			<div class="modal__inner-content scroll-bar">
				<div class="cookie__text modal-text">
					<p>Этот сайт использует файлы cookie и другие технологии, чтобы помочь вам в навигации, а также предоставить
						лучший пользовательский опыт. Соответствующую информацию ты найдешь в нашем
						<a href="#">Положении о конфиденциальности</a>. В дальнейшем ты сможешь в любой момент изменить свои
						Настройки файлов cookie или отозвать свое согласие. Оставаясь на сайте, вы соглашаетесь с использованием
						файлов. Нам необходимо ваше согласие, чтобы мы и наши партнеры могли использовать технически ненужные файлы
						cookie и аналогичные технологии для хранения или получения персональных данных (например, IP-адреса) на
						вашем устройстве. Данные обрабатываются для персонализированного контента и рекламы (на наших и сторонних
						сайтах/приложениях), измерения рекламы и контента, а также для получения информации о целевых группах и
						разработки продуктов. Это также позволяет нам улучшить ваш пользовательский опыт, анализировать ваше
						поведение при использовании и составлять сегменты с псевдонимизированными пользовательскими данными, а также
						предлагать третьим лицам, через наших партнеров, сопоставление данных для персонализации их рекламы и
						возможность идентифицировать похожих пользователей в их собственной базе данных.
					</p>
					<p>Если вы не хотите давать нам свое согласие, пожалуйста, нажмите здесь. Параметры настройки и более
						подробную информацию о целях и партнерах вы можете найти в разделе "Настройки конфиденциальности", отозвать
						согласие, что возможно в любое время, также можно по ссылке в колонтитуле/меню.</p>
					<p>Для выбора и измерения простых рекламных объявлений (так называемая контекстная реклама), а также для
						получения информации о целевых группах и развитии продуктов, ваши личные данные (например, IP-адрес) также
						обрабатываются без cookies некоторыми партнерами на основании законных интересов. Вы можете в любое время
						возразить против такой обработки данных в разделе "Настройки конфиденциальности".</p>
				</div>

				<div class="cookie__settings">
					<p>Мы уважаем конфиденциальность ваших данных. Вы можете изменить настройки файлов cookie или принять их все.
					</p>

					<div class="accordion">
						<div class="cookie__item accordion-item">
							<label class="cookie__item-switch switch">
								<input type="checkbox">
								<span class="slider"></span>
							</label>

							<div class="cookie__item-header accordion-header">
								<div class="cookie__item-toggle accordion-button collapsed" role="button" data-bs-toggle="collapse"
									data-bs-target="#collapse-1" aria-expanded="false" aria-controls="collapse-1"></div>
								<div class="cookie__item-title">Необходимые файлы cookie</div>
							</div>

							<div id="collapse-1" class="toggle-block__hide-content  accordion-collapse collapse">
								<div class="cookie__item-content  accordion-body">
									<p>Обязательные cookie-файлы — cookie-файлы, необходимые для надлежащего
										функционирования интернет-сайта. Они позволяют пользоваться определенными функциями
										интернет-сайта, например, безопасно подключиться к созданному на интернет-сайте
										профилю.</p>
								</div>
							</div>
						</div>

						<div class="cookie__item accordion-item">
							<label class="cookie__item-switch switch">
								<input type="checkbox">
								<span class="slider"></span>
							</label>

							<div class="cookie__item-header accordion-header">
								<div class="cookie__item-toggle accordion-button collapsed" role="button" data-bs-toggle="collapse"
									data-bs-target="#collapse-2" aria-expanded="false" aria-controls="collapse-2"></div>
								<div class="cookie__item-title">Функциональные и персональные файлы cookie</div>
							</div>

							<div id="collapse-2" class="toggle-block__hide-content  accordion-collapse collapse">
								<div class="cookie__item-content  accordion-body">
									<p>Обязательные cookie-файлы — cookie-файлы, необходимые для надлежащего
										функционирования интернет-сайта. Они позволяют пользоваться определенными функциями
										интернет-сайта, например, безопасно подключиться к созданному на интернет-сайте
										профилю.</p>
								</div>
							</div>
						</div>

						<div class="cookie__item accordion-item">
							<label class="cookie__item-switch switch">
								<input type="checkbox">
								<span class="slider"></span>
							</label>

							<div class="cookie__item-header accordion-header">
								<div class="cookie__item-toggle accordion-button collapsed" role="button" data-bs-toggle="collapse"
									data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3"></div>
								<div class="cookie__item-title">Аналитические файлы cookie</div>
							</div>

							<div id="collapse-3" class="toggle-block__hide-content  accordion-collapse collapse">
								<div class="cookie__item-content  accordion-body">
									<p>Обязательные cookie-файлы — cookie-файлы, необходимые для надлежащего
										функционирования интернет-сайта. Они позволяют пользоваться определенными функциями
										интернет-сайта, например, безопасно подключиться к созданному на интернет-сайте
										профилю.</p>
								</div>
							</div>
						</div>

						<div class="cookie__item accordion-item">
							<label class="cookie__item-switch switch">
								<input type="checkbox">
								<span class="slider"></span>
							</label>

							<div class="cookie__item-header accordion-header">
								<div class="cookie__item-toggle accordion-button collapsed" role="button" data-bs-toggle="collapse"
									data-bs-target="#collapse-4" aria-expanded="false" aria-controls="collapse-4"></div>
								<div class="cookie__item-title">Рекламные файлы cookie</div>
							</div>

							<div id="collapse-4" class="toggle-block__hide-content  accordion-collapse collapse">
								<div class="cookie__item-content  accordion-body">
									<p>Обязательные cookie-файлы — cookie-файлы, необходимые для надлежащего
										функционирования интернет-сайта. Они позволяют пользоваться определенными функциями
										интернет-сайта, например, безопасно подключиться к созданному на интернет-сайте
										профилю.</p>
								</div>
							</div>
						</div>

						<div class="cookie__item accordion-item">
							<label class="cookie__item-switch switch">
								<input type="checkbox">
								<span class="slider"></span>
							</label>

							<div class="cookie__item-header accordion-header">
								<div class="cookie__item-toggle accordion-button collapsed" role="button" data-bs-toggle="collapse"
									data-bs-target="#collapse-5" aria-expanded="false" aria-controls="collapse-5"></div>
								<div class="cookie__item-title">Дополнительные файлы cookie</div>
							</div>

							<div id="collapse-5" class="toggle-block__hide-content  accordion-collapse collapse">
								<div class="cookie__item-content  accordion-body">
									<p>Обязательные cookie-файлы — cookie-файлы, необходимые для надлежащего
										функционирования интернет-сайта. Они позволяют пользоваться определенными функциями
										интернет-сайта, например, безопасно подключиться к созданному на интернет-сайте
										профилю.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="modal__footer">
				<div class="modal__footer-top">
					<button class="btn-primary btn-primary--transparent">Auswahl treffen</button>
					<button class="btn-primary" data-bs-dismiss="modal">Alle akzeptieren</button>
				</div>

				<div class="modal__footer-bottom">
					<a class="link link--dashed" href="">Impressum</a>
					<i></i>
					<a class="link link--dashed" href="">Datenschutzerklärung</a>
					<i></i>
					<a class="link link--dashed" href="">Cookie-Erklärung</a>
					<i></i>
					<a class="link link--dashed js-cookie-show-settings" href="#">Settings</a>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="showMessageProblem" tabindex="-1" aria-labelledby="showMessageProblem" aria-hidden="false">
	<div class="modal-dialog message-problem">
		<div class="modal-content message-problem__wrapper">
			<button class="modal-close-btn" type="button" data-bs-dismiss="modal" aria-label="Close">
				<i class="icon-close-big"></i>
			</button>
			<form class="message-problem__box">
				<div class="message-problem__title">
					<span class="me-2">Сообщить о проблеме</span>
					<div class="faq-wrap hovering ">
						<div class="faq-info hovering-block">Пароль должен состоять из восьми или более символов латинского
							алфавита, содержать заглавные и строчные буквы, цифры.<br><br> Для усложнения рекомендуем добавить символы
							и знаки препинания ! @ $ % ^ & * ( ) _ - +</div>
						<i class="hovering-head icon-question-light"></i>
					</div>
				</div>
				<div class="message-problem__item">
					<div class="form-check d-flex align-items-center">
						<input class="form-check-input" type="radio" name="location_filter" id="for_index9" checked="">
						<label class="form-location__area-label form-check-label" for="for_index9">Спам</label>
					</div>
					<div class="form-location__text form-location__text_area">Рассылка спам-сообщений, спам-звонки, размещение
						одинаковых объявлений</div>
				</div>

				<div class="message-problem__item">
					<div class="form-check d-flex align-items-center">
						<input class="form-check-input" type="radio" name="location_filter" id="for_index3" checked="">
						<label class="form-check-label" for="for_index3">Порнографические материалы</label>
					</div>
					<div class="form-location__text form-location__text_area">Публикация порнографических, экстремистских,
						эротических, нецензурных материалов</div>
				</div>

				<div class="message-problem__item">
					<div class="form-check d-flex align-items-center">
						<input class="form-check-input" type="radio" name="location_filter" id="for_index4" checked="">
						<label class="form-location__area-label form-check-label" for="for_index4">Мошенничество</label>
					</div>
					<div class="form-location__text form-location__text_area">Обман, вымогательство, незаконные операции
						с&nbsp;целью наживы</div>
				</div>

				<div class="message-problem__item">
					<div class="form-check d-flex align-items-center">
						<input class="form-check-input" type="radio" name="location_filter" id="for_index7" checked="">
						<label class="form-location__area-label form-check-label" for="for_index7">Обмен или распространение
							запрещенных товаров</label>
					</div>
					<div class="form-location__text form-location__text_area">Наркотической и табачной продукции, алкоголя и
						других запрещенных товаров</div>
				</div>

				<div class="message-problem__item">
					<div class="form-check d-flex align-items-center">
						<input class="form-check-input" type="radio" name="location_filter" id="for_index5" checked="">
						<label class="form-location__area-label form-check-label" for="for_index5">Другое</label>
					</div>
					<div class="form-location__text form-location__text_area">Иная причина нарушения правил сервиса</div>
				</div>

				<div class="field-wrapper field-wrapper_textarea input-js-wrap">
					<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
							class="path2"></span><span class="path3"></span></i>
					<textarea class="input-js  post-form__text post-form__text-popup char-count-input" name="add_description"
						type="text" placeholder="Напишите что-нибудь" maxlength="5000" required=""></textarea>
					<i class="icon-textarea field-wrapper-resize"></i>
					<div class="char-count char-count-body-textarea position-absolute">
						<div class="char-count-max" data-max="Макс. длина 5000 симв.">Макс. длина 5000 симв.</div>
						<div class="char-count-current" data-currentOne="Осталось" data-currentTwo="симв.">Осталось
							<span>5000</span> симв.
						</div>
					</div>
				</div>
				<div class="captcha-wrapper"></div>
				<div class="message-problem__block">
					<button class="message-problem__btn btn-primary" type="submit" value="Отправить">Отправить</button>
					<a href="" class="message-problem__block-close dashed-icon dashed-icon-grey">
						<i class="icon-close"></i>
						<span>Отмена</span>
					</a>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="showMessageThanks" tabindex="-1" aria-labelledby="showMessageProblem" aria-hidden="false">
	<div class="modal-dialog message-problem thanks">
		<div class="modal-content message-problem__wrapper">
			<button class="modal-close-btn" type="button" data-bs-dismiss="modal" aria-label="Close">
				<i class="icon-close-big"></i>
			</button>
			<div class="message-problem__box">
				<div class="message-problem__title">Suchen Expert благодарит вас за ваш отзыв</div>
				<div class="message-problem__text">
					<p>Пожалуйста не беспокойтесь что вы не получите от нас никакого ответа о результатах рассмотрения вашей
						претензии.</p>
					<p>Мы проверим вашу жалобу как можно скорее, и если мы сможем подтвердить нарушение, мы предпримем дальнейшие
						шаги против пользователя.</p>
				</div>
				<button class="thanks__btn btn-primary" type="button" value="Закрыть окно" data-bs-dismiss="modal"
					aria-label="Close">Закрыть окно</button>
			</div>
		</div>
	</div>
</div>

<div class="modal-swiper modal fade" aria-hidden="false" aria-labelledby="modalSwiper" id="modalSwiper" tabindex="-1">
	<div class="modal-swiper__overlay modal-dialog">
		<div class="modal-swiper__wrapper modal-content">
			<div class="modal-swiper__text">
				<p>Потерял паспорт со всеми документами пример длинного заголовка</p>
				<button type="button" data-bs-dismiss="modal" aria-label="Close" class="modal-swiper__close ms-4">
					<i class="icon-close-big"></i>
				</button>
			</div>
			<div class="modal-swiper__box">
				<div class="modal-swiper__content">
					<div class="modal-swiper__img" style="background-image: url('img/layout/popups/swiperModal.png');">
						<div class="modal-swiper__img-center align-content-md-center">
							<img class="post-gallery__item-img" src="img/layout/popups/swiperModal.png" alt="">
						</div>
					</div>
					<div class="modal-swiper__counter">2 — 6</div>
					<div class="modal-swiper__thumbs">
						<div class="modal-swiper__thumbs-arrow me-2"><i class="icon-chevron-left"></i></div>
						<ul class="modal-swiper__thumbs-list">
							<li class="active"><img src="img/layout/popups/icon-1.png" alt=""></li>
							<li><img src="img/layout/popups/icon-1.png" alt=""></li>
							<li><img src="img/layout/popups/icon-1.png" alt=""></li>
							<li><img src="img/layout/popups/icon-1.png" alt=""></li>
							<li><img src="img/layout/popups/icon-1.png" alt=""></li>
							<li><img src="img/layout/popups/icon-1.png" alt=""></li>
						</ul>
						<div class="modal-swiper__thumbs-arrow ms-2"><i class="icon-chevron-right"></i></div>
					</div>
				</div>
				<picture class="modal-swiper__banner">
					<source media="(max-width: 767px)" srcset="img/componets/cards/promo4.jpg">
					<img src="img/m-block/aside/promo3.jpg" alt="">
				</picture>
			</div>
		</div>
	</div>
</div>


<div class="modal fade" aria-labelledby="mapPopup" id="mapPopup" tabindex="-1" aria-hidden="false">
	<div class="modal-dialog map-popup">
		<div class="modal-content map-popup__wrapper">
			<div class="map-popup__box">
				<div class="map-popup__head">
					<button class="modal-close-btn map-popup__back" type="button" data-bs-dismiss="modal" aria-label="Close">
						<i class="icon-arrow-left"></i>
					</button>
					<div class="map-popup__title">
						Haus Mehrfamilienhaus, Wohnhaus
					</div>
					<button class="modal-close-btn map-popup__close" type="button" data-bs-dismiss="modal" aria-label="Close">
						<i class="icon-close-big"></i>
					</button>
				</div>

				<div class="map-popup__location">
					<div class="map-popup__location-title">
						Местонахождение:
					</div>
					<div class="map-popup__location-text">
						<i class="icon-location"></i>
						<span>Calle de San Vicente Ferrer, 28015, Madrid, Spain</span>
					</div>
					<div class="map-popup__block">
						<div class="map-popup__block-left">
							<i class="icon-location-crosshairs"></i>
							<div>
								<span></span>
								<span></span>
								<span></span>
							</div>
							<i class="icon-location"></i>
						</div>
						<div class="map-popup__block-center">
							<div class="auto-search-wrapper">
								<input class="form-location__town-field form-field-textfield" autocomplete="off" type="text"
									value="Cuesta de San Vicente, 28015, M">
							</div>
							<div class="auto-search-wrapper">
								<input class="form-location__town-field form-field-textfield" autocomplete="off" type="text"
									value="Calle de San Vicente Ferrer, 2801">
							</div>
						</div>

						<div class="map-popup__block-right">
							<i class="icon-arrow-down"></i>
						</div>
					</div>
					<div class="map-popup__wrap">
						<button class="map-popup__button btn-primary">Удалить маршрут</button>
					</div>
					<!-- <button class="map-popup__button btn-primary">Построить маршрут</button> -->
				</div>
			</div>
			<div class="map-popup__map">
				<img src="img/map.png" alt="">
			</div>

		</div>
	</div>
</div>
    
  </div>
</body>

</html>