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
  

<header class="header">
  <div class="container">
    <div class="header-info"> <a class="logo logo_header" href="/"><img class="logo-img d-sm-none" src="img/layout/header/logo_m.svg" alt="Suchen Expert"><img class="logo-img d-none d-sm-block" src="img/layout/header/logo.svg" alt="Suchen Expert"></a><a class="btn-list d-none d-md-flex align-items-center justify-content-center site-btn site-btn_green" href="/create.php"><i class="btn-list__icon">+</i> <span class="btn-list__text">Add a listing</span></a>
      <div class="header-user d-flex align-items-center">
        <div class="header-user-notice d-flex align-items-center"><a class="header-user-notice__mess d-flex align-items-center"><i class="icon-bell"> </i><span class="header-user-notice__mess-count">256</span></a><a class="header-user-notice__favorites active d-flex align-items-center"><i class="icon-favorites"></i><span class="header-user-notice__favorites-count">452</span></a></div>

        <div class="user-menu hovering">
          <div class="user-menu-toggle hovering-head ">
            <div class="d-flex align-items-center pe-2">
              <div class="dropdown-circle rounded-circle rounded-circle-xs overflow-hidden mr-2">
                <img class="" src="img/layout/header/profile.png" alt="suchen-technology_user-photo">
              </div>
              <span class="user-menu-title transition text-crop text-left">Dendi</span>
            </div>
            <i class="icon-chevron-down"></i>
          </div>

          <div class="user-menu-body hovering-block">
            <ul class="header-user-list">
              <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i class="icon-goprofile"></i><span class="header-user-list__item-text">Profile</span></a></li>
              <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i class="icon-list"></i><span class="header-user-list__item-text">Listings</span></a></li>
              <li class="header-user-list__item"> <a class="header-user-list__item-link" href="/messages.php"><i class="icon-message"></i><span class="header-user-list__item-text">Messages</span></a></li>
              <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i class="icon-bell"></i><span class="header-user-list__item-text">Notifications</span></a></li>
              <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i class="icon-favorites"></i><span class="header-user-list__item-text">Favorites</span></a></li>
              <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i class="icon-file-invoice"></i><span class="header-user-list__item-text">Invoicedata</span></a></li>
              <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i class="icon-gear"></i><span class="header-user-list__item-text">Settings</span></a></li>
              <hr class="header-user-list__item-line">
              <li class="header-user-list__item"> <a class="header-user-list__item-link" href="#"><i class="icon-exit"></i><span class="header-user-list__item-text">Logout</span></a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="form-wrapper">
      <div class="form-wrapper-inner d-flex align-items-center justify-content-between"><a class="logo logo_header" href="/"><img class="logo-img" src="img/layout/header/logo.svg" alt="Suchen Expert"></a>
        <form class="search-form d-flex align-items-center justify-content-between" action="#">
          <div class="location-block location-block_search d-flex align-items-center justify-content-between">
            <label class="switch">
              <input type="checkbox" id="SwitchLocation" checked>
              <span class="slider"></span>
            </label>
            <div class="location-block__controller d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#location_modal">
              <i class="icon-location"></i>
              <a class="location-block__text d-none d-sm-block">
                <span class="dashed-text">Oeder Weg, 12,
                  Франкфурт-ам-Майн, Франкфурт-на-Майне
                </span>
              </a>

              <i class="icon-chevron-down"> </i>
            </div>
          </div>
          <div class="search-form-fields form-js">
            <div class="search-form-fields-inner d-flex align-items-center justify-content-between">
              <div class="d-flex form-input-text-wrap input-js-wrap">
                <i class="icon-js icon-x-mark-light"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                <input class="form-input-text input-js" type="search" name="search-text" placeholder="Search...">
                <button class="search-form__btn" type="submit" value="">
                  <i class="icon-search"></i>
                </button>
              </div>
            </div>
            <div class="search-list-wrapper d-none" id="main_search">
              <div class="search-list scroll-bar">
                <div class="search-list__item-type">
                  <a class="search-list__item-type-link" href="#">
                    <span class="search-list__item-type-text">Потерял </span>
                  </a>
                </div>
                <a class="search-list__item search-list__item_cats d-flex align-items-center" href="#"><i class="icon-plants-thin"> </i><span class="search-list__item-text">bmw </span><span class="search-list__item-separated">&nbsp;/&nbsp;</span><span class="search-list__item-cat-text">bmw</span></a><a class="search-list__item search-list__item_cats d-flex align-items-center" href="#"><i class="icon-sports-thin"> </i><span class="search-list__item-text">bmw </span><span class="search-list__item-separated">&nbsp;/&nbsp;</span><span class="search-list__item-cat-text">bmw</span></a><a class="search-list__item search-list__item_cats d-flex align-items-center" href="#"><i class="icon-sports-thin"></i><span class="search-list__item-text">bmw </span><span class="search-list__item-separated">&nbsp;/&nbsp;</span><span class="search-list__item-cat-text">bmw</span></a>
                <div class="search-list__item-type d-flex align-items-center justify-content-between"> <a class="search-list__item-type-link" href="#"> <span class="search-list__item-type-text">История
                      запросов </span></a><a class="search-list__item-link">Очистить историю</a></div>
                <div class="search-list__item search-list__item_cats search-list__item_history d-flex align-items-center justify-content-between">
                  <a class="search-list__item-text">Кошелёк женский </a><a class="search-list__item-text">Удалить</a>
                </div>
                <div class="search-list__item search-list__item_cats search-list__item_history d-flex align-items-center justify-content-between">
                  <a class="search-list__item-text">Кошелёк женский </a><a class="search-list__item-text">Удалить </a>
                </div>
                <div class="search-list__item search-list__item_cats search-list__item_history d-flex align-items-center justify-content-between">
                  <a class="search-list__item-text">Кошелёк женский </a><a class="search-list__item-text">Удалить </a>
                </div>
                <div class="search-list__item-type"> <a class="search-list__item-type-link" href="#"> <span class="search-list__item-type-text">Потерял </span></a></div>
                <div class="search-list__item search-list__item_cats d-flex align-items-center"><i class="icon-sports-thin"> </i><span class="search-list__item-text">bmw </span><span class="search-list__item-separated">&nbsp;/&nbsp;</span><span class="search-list__item-cat-text">bmw</span></div>
                <div class="search-list__item search-list__item_cats d-flex align-items-center"><i class="icon-sports-thin"> </i><span class="search-list__item-text">bmw </span><span class="search-list__item-separated">&nbsp;/&nbsp;</span><span class="search-list__item-cat-text">bmw</span></div>
                <div class="search-list__item search-list__item_cats d-flex align-items-center"><i class="icon-sports-thin"> </i><span class="search-list__item-text">bmw </span><span class="search-list__item-separated">&nbsp;/&nbsp;</span><span class="search-list__item-cat-text">bmw</span></div>
                <div class="search-list__item search-list__item_cats d-flex align-items-center"><i class="icon-sports-thin"> </i><span class="search-list__item-text">bmw </span><span class="search-list__item-separated">&nbsp;/&nbsp;</span><span class="search-list__item-cat-text">bmw</span></div>
                <div class="search-list__item search-list__item_cats d-flex align-items-center"><i class="icon-sports-thin"> </i><span class="search-list__item-text">bmw </span><span class="search-list__item-separated">&nbsp;/&nbsp;</span><span class="search-list__item-cat-text">bmw</span></div>
                <div class="search-list__item search-list__item_cats d-flex align-items-center"><i class="icon-sports-thin"> </i><span class="search-list__item-text">bmw </span><span class="search-list__item-separated">&nbsp;/&nbsp;</span><span class="search-list__item-cat-text">bmw</span></div>
                <div class="search-list__item search-list__item_cats d-flex align-items-center"><i class="icon-sports-thin"> </i><span class="search-list__item-text">bmw </span><span class="search-list__item-separated">&nbsp;/&nbsp;</span><span class="search-list__item-cat-text">bmw</span></div>
              </div><a class="search-list-link search-list-link_all" href="#">Показать все результаты</a>
              <div class="search-list-link search-list-link_no"> Ничего не найдено</div>
            </div>
          </div>
        </form>
      </div>
    </div>

  </div>
  <div class="nav-wrapper container">
    <nav class="nav">
      <div class="nav-inner types2">
        <ul class="nav-list d-flex types-head2">
          <li class="nav-list__item types-head-elem" data-target="#type_1">
            <div class="nav-list__item-link">
              <div class="nav-list__item-link-inner d-flex align-items-center justify-content-center"><i class="icon-lost"> </i><span class="nav-list__item-text">Lost </span><i class="icon-chevron-down"></i></div>
            </div>
          </li>
          <li class="nav-list__item types-head-elem" data-target="#type_2">
            <div class="nav-list__item-link">
              <div class="nav-list__item-link-inner d-flex align-items-center justify-content-center"><i class="icon-found"> </i><span class="nav-list__item-text">Found </span><i class="icon-chevron-down"></i></div>
            </div>
          </li>
          <li class="nav-list__item types-head-elem" data-target="#type_3">
            <div class="nav-list__item-link">
              <div class="nav-list__item-link-inner d-flex align-items-center justify-content-center"><i class="icon-give-away"> </i><span class="nav-list__item-text">Give away </span><i class="icon-chevron-down"> </i></div>
            </div>
          </li>
          <li class="nav-list__item types-head-elem" data-target="#type_4">
            <div class="nav-list__item-link">
              <div class="nav-list__item-link-inner d-flex align-items-center justify-content-center"><i class="icon-incidents"> </i><span class="nav-list__item-text">Incidents </span><i class="icon-chevron-down"></i></div>
            </div>
          </li>
          <li class="nav-list__item types-head-elem" data-target="#type_5">
            <div class="nav-list__item-link">
              <div class="nav-list__item-link-inner d-flex align-items-center justify-content-center"><i class="icon-services"> </i><span class="nav-list__item-text">Services </span><i class="icon-chevron-down"></i></div>
            </div>
          </li>
          <li class="nav-list__item types-head-elem" data-target="#type_6">
            <div class="nav-list__item-link nav-list__item-link_active">
              <div class="nav-list__item-link-inner d-flex align-items-center justify-content-center"><i class="icon-exchange"> </i><span class="nav-list__item-text">Exchange </span><i class="icon-chevron-down"> </i></div>
            </div>
          </li>
        </ul>
      </div>
    </nav>
  </div>
  <div class="types">
    <div class="container">
      <nav class="position-relative">
        <ul class="types-head w-100 nav flex-nowrap scroll-hidden d-none">
          <li class="types-head-elem mr-2 d-flex align-items-center" data-target="#type_1">
            <a class="white-space-nowrap btn-md d-flex align-items-center h-100 py-1 pl-4 pr-3" href="#">
              <i class="fa-solid fa-compass-slash mr-2"></i>Lost
              <i class="fa-light fa-chevron-down text-3 transition ml-2"></i>
            </a>
          </li>
          <li class="types-head-elem mr-2 d-flex align-items-center" data-target="#type_2">
            <a class="white-space-nowrap btn-md d-flex align-items-center h-100 py-1 pl-4 pr-3" href="#">
              <i class="fa-solid fa-glasses-round mr-2"></i>Found
              <i class="fa-light fa-chevron-down text-3 transition ml-2"></i>
            </a>
          </li>
          <li class="types-head-elem mr-2 d-flex align-items-center" data-target="#type_3">
            <a class="white-space-nowrap btn-md d-flex align-items-center h-100 py-1 pl-4 pr-3" href="#">
              <i class="fa-sharp fa-solid fa-heart mr-2"></i>To give away<i class="fa-light fa-chevron-down text-3 transition ml-2"></i>
            </a>
          </li>
          <li class="types-head-elem mr-2 d-flex align-items-center" data-target="#type_4">
            <a class="white-space-nowrap btn-md d-flex align-items-center h-100 py-1 pl-4 pr-3" href="#">
              <i class="fa-solid fa-brake-warning mr-2"></i>Incident<i class="fa-light fa-chevron-down text-3 transition ml-2"></i>
            </a>
          </li>
          <li class="types-head-elem mr-2 d-flex align-items-center" data-target="#type_5">
            <a class="white-space-nowrap btn-md d-flex align-items-center h-100 py-1 pl-4 pr-3" href="#">
              <i class="fa-solid fa-handshake mr-2"></i>Service<i class="fa-light fa-chevron-down text-3 transition ml-2"></i>
            </a>
          </li>
          <li class="types-head-elem mr-2 d-flex align-items-center" data-target="#type_6">
            <a class="white-space-nowrap btn-md d-flex align-items-center h-100 py-1 pl-4 pr-3" href="#">
              <i class="fa-solid fa-hand-holding-hand mr-2"></i>Exchange<i class="fa-light fa-chevron-down text-3 transition ml-2"></i>
            </a>
          </li>
        </ul>

        <div class="types-body left-0px position-absolute">
          <div class="nav position-absolute types-body-elem" id="type_1">
            <div class="dropdown-list-inner">
              <span class="often-title">Часто посещаемые категории2</span>
              <div class="dropdown-list-wrapper">
                <ul class="dropdown-list dropdown-list_often">
                  <li class="dropdown-list__desc">У вас пока отсутствуют часто посещаемые категории</li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Спортивный инвертарь</span>
                      <span class="dropdown-list__item-count">558</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Ключи</span>
                      <span class="dropdown-list__item-count">150</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Документы</span>
                      <span class="dropdown-list__item-count">123</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Одежда</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                </ul>

                <ul class="dropdown-list dropdown-list_column">
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Велосипеды</span>
                      <span class="dropdown-list__item-count">558</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Кошельки</span>
                      <span class="dropdown-list__item-count">150</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Ювелирные изделия</span>
                      <span class="dropdown-list__item-count">123</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Животные</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Автомобили</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Инструменты</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Люди</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Сумки</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Вещи</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Почта</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Спортивный инвентарь</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Билеты</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Игрушки</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Другое</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                </ul>
              </div>
            </div>
          </div>

          <div class="nav position-absolute types-body-elem" id="type_2">
            <div class="dropdown-list-inner">
              <span class="often-title">Часто посещаемые категории2</span>
              <div class="dropdown-list-wrapper">
                <ul class="dropdown-list dropdown-list_often">
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Спортивный инвертарь</span>
                      <span class="dropdown-list__item-count">558</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Ключи</span>
                      <span class="dropdown-list__item-count">150</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Документы</span>
                      <span class="dropdown-list__item-count">123</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Одежда</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                </ul>
                <ul class="dropdown-list dropdown-list_column">
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Велосипеды</span>
                      <span class="dropdown-list__item-count">558</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Кошельки</span>
                      <span class="dropdown-list__item-count">150</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Ювелирные изделия</span>
                      <span class="dropdown-list__item-count">123</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Животные</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Автомобили</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Инструменты</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Люди</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Сумки</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Вещи</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Почта</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Спортивный инвентарь</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Билеты</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Игрушки</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">Другое</span>
                      <span class="dropdown-list__item-count">115</span>
                    </a>
                  </li>
                  
                </ul>
              </div>
            </div>
          </div>

          <div class="nav position-absolute types-body-elem" id="type_3">
            <div class="dropdown-list-inner">
              dsfsdfsdfds
            </div>
          </div>

          <div class="nav position-absolute types-body-elem" id="type_4">
            <div class="dropdown-list-inner">
              dsfsdfsdfds
            </div>
          </div>

          <div class="nav position-absolute types-body-elem" id="type_5">
            <div class="dropdown-list-inner">
              dsfsdfsdfds
            </div>
          </div>

          <div class="nav position-absolute types-body-elem" id="type_6">
            <div class="dropdown-list-inner">
              <span class="often-title">Часто посещаемые категории2</span>
              <div class="dropdown-list-wrapper">
                <ul class="dropdown-list dropdown-list_often">
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">lost</span>
                      <span class="dropdown-list__item-count">lost</span>
                    </a>
                  </li>
                </ul>
                <ul class="dropdown-list dropdown-list_column">
                  <li class="dropdown-list__item">
                    <a class="dropdown-list__item-link" href="#">
                      <i class="icon-lost"></i>
                      <span class="dropdown-list__item-text">lost</span>
                      <span class="dropdown-list__item-count">lost</span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>

        </div>
      </nav>
    </div>
  </div>
  <div class="notifications">
    <div class="notifications__wrap">
      <div class="notifications__backdrop"></div>
      <div class="notifications__block block">
        <!-- Header block of notifications -->
        <div class="block__header d-flex align-items-center justify-content-between">
          <div class="block__header-leftside">
            <span class="icon-bell"></span>
            <h3 class="block__header-title">
              Notifications
            </h3>
          </div>
          <div class="block__header-rightside">
            <button class="block__header-rightside-btn">
              <span class="icon-arrow-right"></span>
            </button>
          </div>
        </div>
        <!-- show in template 1 -->
        <div class="block__empty empty">
          <h4 class="empty__title">
            Новых уведомлений пока нет
          </h4>
          <p class="empty__description">
            Как только вы получите новое уведомление, оно появится здесь.
          </p>
          <img class="empty__illustration" src="img/layout/header/illustration.svg" alt="Illustration">
        </div>
        <!-- show in template 2 -->
        <ul class="notifications__messages">
          
          
          <li class="notifications__message message ad">
            <span class="icon-close"></span>
            <a href="#" class="message__link">
              <img src="img/layout/header/ad.png" alt="ad" class="message__avatar">
              <div class="message__info">
                <div class="d-flex align-items-center justify-content-between">
                  <h6 class="message__title">Täglich werden bis zu 27 Containe</h6>
                  <div class="message__date">
                    <span class="circle"></span>
                    29.11.22 16:45

                  </div>
                </div>
                <p class="message__description">1000369</p>
                <div class="message__status">
                  
                  <span class="icon-regular">
                    <svg viewBox="0 0 13 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M2.78571 6.5V4.5C2.78571 2.29094 4.44844 0.5 6.5 0.5C8.55156 0.5 10.2143 2.29094 10.2143 4.5V6.5H11.1429C12.1672 6.5 13 7.39687 13 8.5V14.5C13 15.6031 12.1672 16.5 11.1429 16.5H1.85714C0.831362 16.5 0 15.6031 0 14.5V8.5C0 7.39687 0.831362 6.5 1.85714 6.5H2.78571ZM4.17857 6.5H8.82143V4.5C8.82143 3.11937 7.78259 2 6.5 2C5.21741 2 4.17857 3.11937 4.17857 4.5V6.5ZM1.39286 14.5C1.39286 14.775 1.60062 15 1.85714 15H11.1429C11.3982 15 11.6071 14.775 11.6071 14.5V8.5C11.6071 8.225 11.3982 8 11.1429 8H1.85714C1.60062 8 1.39286 8.225 1.39286 8.5V14.5Z" fill="currentColor" />
                      <path d="M2.78571 6.5V4.5C2.78571 2.29094 4.44844 0.5 6.5 0.5C8.55156 0.5 10.2143 2.29094 10.2143 4.5V6.5H11.1429C12.1672 6.5 13 7.39687 13 8.5V14.5C13 15.6031 12.1672 16.5 11.1429 16.5H1.85714C0.831362 16.5 0 15.6031 0 14.5V8.5C0 7.39687 0.831362 6.5 1.85714 6.5H2.78571ZM4.17857 6.5H8.82143V4.5C8.82143 3.11937 7.78259 2 6.5 2C5.21741 2 4.17857 3.11937 4.17857 4.5V6.5ZM1.39286 14.5C1.39286 14.775 1.60062 15 1.85714 15H11.1429C11.3982 15 11.6071 14.775 11.6071 14.5V8.5C11.6071 8.225 11.3982 8 11.1429 8H1.85714C1.60062 8 1.39286 8.225 1.39286 8.5V14.5Z" fill="#012169" fill-opacity="0.05" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M4.58907 13.8557C4.85627 14.1397 5.28949 14.1397 5.55669 13.8557L6.52431 12.8271L7.49194 13.8557C7.75914 14.1397 8.19235 14.1397 8.45956 13.8557C8.72676 13.5716 8.72676 13.1112 8.45956 12.8271L7.49193 11.7986L8.45955 10.7701C8.72675 10.4861 8.72675 10.0256 8.45955 9.74158C8.19235 9.45756 7.75913 9.45756 7.49193 9.74158L6.52431 10.7701L5.5567 9.74158C5.2895 9.45756 4.85628 9.45756 4.58908 9.74158C4.32188 10.0256 4.32188 10.4861 4.58908 10.7701L5.55669 11.7986L4.58907 12.8271C4.32187 13.1112 4.32187 13.5716 4.58907 13.8557Z" fill="currentColor" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M4.58907 13.8557C4.85627 14.1397 5.28949 14.1397 5.55669 13.8557L6.52431 12.8271L7.49194 13.8557C7.75914 14.1397 8.19235 14.1397 8.45956 13.8557C8.72676 13.5716 8.72676 13.1112 8.45956 12.8271L7.49193 11.7986L8.45955 10.7701C8.72675 10.4861 8.72675 10.0256 8.45955 9.74158C8.19235 9.45756 7.75913 9.45756 7.49193 9.74158L6.52431 10.7701L5.5567 9.74158C5.2895 9.45756 4.85628 9.45756 4.58908 9.74158C4.32188 10.0256 4.32188 10.4861 4.58908 10.7701L5.55669 11.7986L4.58907 12.8271C4.32187 13.1112 4.32187 13.5716 4.58907 13.8557Z" fill="#012169" fill-opacity="0.05" />
                    </svg>
                  </span>
                  Объявление отклонено
                  
                </div>
              </div>
            </a>
          </li>
          
          
          
          <li class="notifications__message message ad">
            <span class="icon-close"></span>
            <a href="#" class="message__link">
              <img src="img/layout/header/ad.png" alt="ad" class="message__avatar">
              <div class="message__info">
                <div class="d-flex align-items-center justify-content-between">
                  <h6 class="message__title">Täglich werden bis zu 27 Containe</h6>
                  <div class="message__date">
                    <span class="icon-double-check"></span>
                    29.11.22 16:45

                  </div>
                </div>
                <p class="message__description">1000369</p>
                <div class="message__status">
                  
                  <span class="icon-check-light"></span>
                  Опубликовано
                  
                </div>
              </div>
            </a>
          </li>
          
          
          
          <li class="notifications__message message system">
            <span class="icon-close"></span>
            <a href="#" class="message__link">
              <img src="img/layout/header/exclamation.svg" alt="exclamation" class="message__avatar">
              <div class="message__info">
                <h6 class="message__title">Изменение правил сервиса</h6>
                <p class="message__description">С 5.12.2022 вступают в силу новые</p>
              </div>
              <div class="message__date">
                <div class="position-relative d-flex align-items-center">
                  <span class="circle"></span>
                  29.11.22 16:45
                </div>
              </div>
            </a>
          </li>
          
          
          
          <li class="notifications__message message system">
            <span class="icon-close"></span>
            <a href="#" class="message__link">
              <img src="img/layout/header/notif.svg" alt="exclamation" class="message__avatar">
              <div class="message__info">
                <h6 class="message__title">Рекламное объявление</h6>
                <p class="message__description">С 5.12.2022 вступают в силу новые</p>
              </div>
              <div class="message__date">
                <div class="position-relative d-flex align-items-center">
                  <span class="icon-double-check"></span>
                  29.11.22 16:45
                </div>
              </div>
            </a>
          </li>
          
          
          
          <li class="notifications__message message mail">
            <span class="icon-close"></span>
            <a href="#" class="message__link">
              <img src="img/layout/header/message.svg" alt="message" class="message__avatar">
              <div class="message__info">
                <div class="d-flex align-items-center justify-content-between">
                  <h6 class="message__title">Сообщение</h6>
                  <div class="message__date">
                    <span class="circle"></span>
                    29.11.22 16:45
                  </div>
                </div>
                <p class="message__description">Ок, спасибо! Здесь будет текст сообщения</p>
                <p class="message__mailer">Eryk Kliain</p>
              </div>
            </a>
          </li>
          
          
          
          <li class="notifications__message message ad">
            <span class="icon-close"></span>
            <a href="#" class="message__link">
              <img src="img/layout/header/ad.png" alt="ad" class="message__avatar">
              <div class="message__info">
                <div class="d-flex align-items-center justify-content-between">
                  <h6 class="message__title">Täglich werden bis zu 27 Containe</h6>
                  <div class="message__date">
                    <span class="icon-double-check"></span>
                    29.11.22 16:45

                  </div>
                </div>
                <p class="message__description">1000369</p>
                <div class="message__status">
                  
                  <span class="icon-check-light"></span>
                  Опубликовано
                  
                </div>
              </div>
            </a>
          </li>
          
          
          
          <li class="notifications__message message ad">
            <span class="icon-close"></span>
            <a href="#" class="message__link">
              <img src="img/layout/header/ad.png" alt="ad" class="message__avatar">
              <div class="message__info">
                <div class="d-flex align-items-center justify-content-between">
                  <h6 class="message__title">Täglich werden bis zu 27 Containe</h6>
                  <div class="message__date">
                    <span class="icon-double-check"></span>
                    29.11.22 16:45

                  </div>
                </div>
                <p class="message__description">1000369</p>
                <div class="message__status">
                  
                  <span class="icon-check-light"></span>
                  Опубликовано
                  
                </div>
              </div>
            </a>
          </li>
          
          
          
          <li class="notifications__message message ad">
            <span class="icon-close"></span>
            <a href="#" class="message__link">
              <img src="img/layout/header/ad.png" alt="ad" class="message__avatar">
              <div class="message__info">
                <div class="d-flex align-items-center justify-content-between">
                  <h6 class="message__title">Täglich werden bis zu 27 Containe</h6>
                  <div class="message__date">
                    <span class="icon-double-check"></span>
                    29.11.22 16:45

                  </div>
                </div>
                <p class="message__description">1000369</p>
                <div class="message__status">
                  
                  <span class="icon-check-light"></span>
                  Опубликовано
                  
                </div>
              </div>
            </a>
          </li>
          
          
          
          <li class="notifications__message message ad">
            <span class="icon-close"></span>
            <a href="#" class="message__link">
              <img src="img/layout/header/ad.png" alt="ad" class="message__avatar">
              <div class="message__info">
                <div class="d-flex align-items-center justify-content-between">
                  <h6 class="message__title">Täglich werden bis zu 27 Containe</h6>
                  <div class="message__date">
                    <span class="icon-double-check"></span>
                    29.11.22 16:45

                  </div>
                </div>
                <p class="message__description">1000369</p>
                <div class="message__status">
                  
                  <span class="icon-check-light"></span>
                  Опубликовано
                  
                </div>
              </div>
            </a>
          </li>
          
          
          
          <li class="notifications__message message ad">
            <span class="icon-close"></span>
            <a href="#" class="message__link">
              <img src="img/layout/header/ad.png" alt="ad" class="message__avatar">
              <div class="message__info">
                <div class="d-flex align-items-center justify-content-between">
                  <h6 class="message__title">Täglich werden bis zu 27 Containe</h6>
                  <div class="message__date">
                    <span class="icon-double-check"></span>
                    29.11.22 16:45

                  </div>
                </div>
                <p class="message__description">1000369</p>
                <div class="message__status">
                  
                  <span class="icon-check-light"></span>
                  Опубликовано
                  
                </div>
              </div>
            </a>
          </li>
          
          
          
          <li class="notifications__message message ad">
            <span class="icon-close"></span>
            <a href="#" class="message__link">
              <img src="img/layout/header/ad.png" alt="ad" class="message__avatar">
              <div class="message__info">
                <div class="d-flex align-items-center justify-content-between">
                  <h6 class="message__title">Täglich werden bis zu 27 Containe</h6>
                  <div class="message__date">
                    <span class="icon-double-check"></span>
                    29.11.22 16:45

                  </div>
                </div>
                <p class="message__description">1000369</p>
                <div class="message__status">
                  
                  <span class="icon-check-light"></span>
                  Опубликовано
                  
                </div>
              </div>
            </a>
          </li>
          
          
        </ul>
        <!-- show in template 2 -->
        <div class="block__footer align-items-center justify-content-between">
          <p class="block__footer-description d-flex align-items-center gap-1">
            <span class="new">new 10</span>
            <span class="div">/</span>
            <span class="curr">current 13 of 14</span>
          </p>
          <button class="block__footer-btn">
            <span class="icon-trash-light"></span>
            Delete
          </button>
        </div>
      </div>
    </div>
  </div>
</header>
<div class="d-flex justify-content-center position-relative">
  <div class="main-container">
    <div class="main-wrapper container">
      
<div class="user-ads">
  <div class="user-ads__wrapper row">
    <main class="col-12 d-flex mb-5">
      <div class="col-12 col-lg-9">
        <a href="#" class="user-ads__link-back d-flex">
          <span class="icon-arrow-left"></span>
          <span class="text">
            Назад к объявлению: «Потерял паспорт со всеми документами пример длинного заголовка»
          </span>
        </a>
        
<div class="post-user-wrapper d-grid d-lg-none">
	<div class="build-block-one">
		<div class="post-user d-flex align-items-center">
			<a class="post-user__img-link" href="">
				<div class="post-user__wrap">
					<img class="post-user__img" src="img/componets/post/avatar.jpg" alt="User">
				</div>
				<i class="icon-user"></i>
			</a>
			<div class="post-user__info">
				<a class="post-user__name text-crop-2" href="#">Suchen Technology GmbH</a>
				<span class="post-user__status">Онлайн в 16:45</span>
			</div>
		</div>
		<div class="post-user__raiting-wrapper d-flex align-items-center">
			<div class="post-user__grade">5.0</div>
			<div class="post-user__raiting"><a class="post-user__raiting-text" href="/rates.php">
					<div class="rating-result d-flex">
						<i class="icon-star"></i>
						<i class="icon-star"></i>
						<i class="icon-star"></i>
						<i class="icon-star-light"></i>
						<i class="icon-star-light"></i>
					</div>
					<span class="link link--dashed text-crop post-text-evaluation">10 оценок</span>
				</a>
			</div>
		</div>
		<div class="post-user_cards">
			<div><a class="post-user_cards-link" href="#">7 активных объявлений </a></div>
			<div><a class="post-user_cards-link" href="#">23 активных объявлений</a></div>
		</div>
	</div>
	<div class="build-block-two">
		<div class="notice-wrapper">
			<a class="post-phone-link dashed-icon dashed-icon-green card-phone-link_inline iam" href="#">
				<i class="icon-phone"> </i>
				<span class="post-phone-link__text">+44 787 123 45 67</span>
			</a>
			<div class="notice-content">
				<a class="notice-close-btn">
					<i class="icon-close"></i>
				</a>
				<div class="notice-text">Вы не можете позвонить сами себе</div>
			</div>
		</div>
		<a class="post-user__location" href="#">
			<i class="icon-location me-2"></i>
			<span class="post-user__location-text">60326 Deutschland Frankfurt am Main </span>
		</a>
		<div class="post-user__opening-hours">
			<i class="icon-clock-fatt me-1"></i>
			<span class="post-user__opening-hours-text">Mo - Sa: 10:00 - 18:30</span>
		</div>
		<div class="post-user__site-wrap">
			<a class="post-user__site text-crop link-green" href="#">www.suchen.expert</a>
		</div>
	</div>
	<div class="build-block-three">
		<div class="post-phone-wrapper">
			<div class="notice-wrapper">
				<a class="post-letter-link btn-border btn-border-green iam" href="#">
					<span class="post-phone-link__text">Написать сообщение</span>
				</a>
				<div class="notice-content">
					<a class="notice-close-btn">
						<i class="icon-close"></i>
					</a>
					<div class="notice-text">Вы не можете написать сообщение сами себе</div>
				</div>
			</div>
		</div>
		<div class="post-user__date">Действует с: 30.08.2022</div>
		<div class="notice-wrapper"><a class="iam post-user__subscribe-link d-flex align-items-center justify-content-center" href="#"><i class="icon-flag-down"> </i><span class="post-user__subscribe-link-text">Подписаться</span></a>
			<div class="notice-content"> <a class="notice-close-btn"><i class="icon-close"></i></a>
				<div class="notice-text">Вы не можете подписаться сами на себя</div>
			</div>
		</div>
	</div>
</div>

        <div class="user-ads__header">
          <div class="user-ads__title d-flex align-items-end">
            <h2>Активные объявления</h2>
            <span>12</span>
          </div>
          <a class="user-ads__type d-flex align-items-center">
            <span class="icon-archived"></span>
            <span class="dashed-border">
              Архивные объявления (65)
            </span>
          </a>
        </div>
        <div class="user-ads__filter">
          <div id="filter-listings" class="filter-listings">
    <div class="filter-listings__top d-flex">
        <div class="filter-listings__toggle collapsed" data-bs-toggle="collapse" data-bs-target="#collapseFilter" aria-controls="collapseFilter" aria-expanded="false" role="button">
            <div class="filter-listings__wrapper">
                <i class="icon-filter"></i>
                <span class="filter-listings__text">Фильтр</span>
                <span class="filter-listings__round"></span>
            </div>
            <i class="icon-chevron-down"></i>
        </div>
   
        <div class="filter-listings__search">
            <input class="filter-listings__search-input" type="search" name="search-text" placeholder="Поиск...">
            <button class="filter-listings__search-btn-submit" type="submit">
                <i class="icon-search"></i>
            </button>
        </div>
    </div>

    <div class="filter-listings__bottom collapse" id="collapseFilter">
        <div class="filter-listings__bottom-inner">

            <div class="filter-listings__fields row">
                <!--Тип объявления-->
                <div class="col-12 col-lg-4 col-sm-12">
                    <div class="filter-item cat-select-wrapper select-wrapper">
                        <div class="filter-title">Тип объявления: <span>Нашел</span></div>

                        <a class="cat-select-btn d-flex align-items-center justify-content-between" href="#" data-bs-toggle="collapse" role="button" data-bs-target="#cat-select" aria-controls="cat-select" aria-expanded="false" aria-label="Выбор категории">
                            <span class="cat-select-btn-text select-text">Выберите тип </span>
                            <i class="icon-chevron-down"></i>
                        </a>

                        <div class="cat-select-list-wrapper scroll-bar collapse js-collapse-element" id="cat-select">
                            <ul class="cat-select-list">
                                <li class="cat-select__item"><a class="cat-select__item-link select-link active" href="#"> <i class="icon-lost"></i> <span class="cat-select__item-link-text">Потерял</span></a></li>
                                <li class="cat-select__item"><a class="cat-select__item-link select-link" href="#"> <i class="icon-found"></i> <span class="cat-select__item-link-text">Нашёл</span></a></li>
                                <li class="cat-select__item"><a class="cat-select__item-link select-link" href="#"> <i class="icon-give-away"></i> <span class="cat-select__item-link-text">Отдам даром</span></a></li>
                                <li class="cat-select__item"><a class="cat-select__item-link select-link" href="#"> <i class="icon-incidents"></i> <span class="cat-select__item-link-text">Происшествие</span></a></li>
                                <li class="cat-select__item"><a class="cat-select__item-link select-link" href="#"> <i class="icon-services"></i> <span class="cat-select__item-link-text">Услуги</span></a></li>
                                <li class="cat-select__item"><a class="cat-select__item-link select-link" href="#"> <i class="icon-exchange"></i> <span class="cat-select__item-link-text">Обмен</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!--Категории объявления-->
                <div class="col-12 col-lg-4 col-sm-12">
                    <div class="filter-item cat-select-wrapper select-wrapper">
                        <div class="filter-title">Категории объявления: <span>Ключи</span></div>

                        <a class="cat-select-btn d-flex align-items-center justify-content-between" href="#" data-bs-toggle="collapse" role="button" data-bs-target="#cat-select2" aria-controls="cat-select2" aria-expanded="false" aria-label="Выбор категории">
                            <span class="cat-select-btn-text select-text">Выберите категорию </span>
                            <i class="icon-chevron-down"></i>
                        </a>

                        <div class="cat-select-list-wrapper scroll-bar collapse  js-collapse-element" id="cat-select2">
                            <ul class="cat-select-list">
                                <li class="cat-select__item"> <a class="cat-select__item-link select-link" href="#"> <i class="icon-bicycles-thin"></i> <span class="cat-select__item-link-text">Велосипеды</span></a></li>
                                <li class="cat-select__item"> <a class="cat-select__item-link select-link" href="#"> <i class="icon-bicycles-thin"></i> <span class="cat-select__item-link-text">Ключи</span></a></li>
                                <li class="cat-select__item"> <a class="cat-select__item-link select-link" href="#"> <i class="icon-bicycles-thin"></i> <span class="cat-select__item-link-text">Документы </span></a></li>
                                <li class="cat-select__item"> <a class="cat-select__item-link select-link" href="#"> <i class="icon-bicycles-thin"></i> <span class="cat-select__item-link-text">Одежда</span></a></li>
                                <li class="cat-select__item"> <a class="cat-select__item-link select-link" href="#"> <i class="icon-bicycles-thin"></i> <span class="cat-select__item-link-text">Животные</span></a></li>
                                <li class="cat-select__item"> <a class="cat-select__item-link select-link" href="#"> <i class="icon-bicycles-thin"></i> <span class="cat-select__item-link-text">Автомобили</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!--Сортировать по-->
                <div class="col-12 col-lg-4 col-sm-12">
                    <div class="filter-item cat-select-wrapper select-wrapper">
                        <div class="filter-title">Сортировать по:</div>

                        <a class="cat-select-btn d-flex align-items-center justify-content-between" href="#" data-bs-toggle="collapse" role="button" data-bs-target="#sort-switcher" aria-controls="sort-switcher" aria-expanded="false" aria-label="Выбор категории">
                            <span class="cat-select-btn-text select-text">Сортировать по</span>
                            <i class="icon-chevron-down"></i>
                        </a>

                        <div class="cat-select-list-wrapper scroll-bar collapse js-collapse-element" id="sort-switcher">
                            <ul class="cat-select-list">
                                <li class="cat-select__item">
                                    <a class="cat-select__item-link select-link active" href="#">
                                        <i class="icon-sorting-down"></i>
                                        <span class="cat-select__item-link select-link-text">По дате</span>
                                    </a>
                                </li>

                                <li class="cat-select__item">
                                    <a class="cat-select__item-link select-link" href="#">
                                        <i class="icon-sorting-up"></i>
                                        <span class="cat-select__item-link select-link-text">По дате</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="filter-listings__footer">
                <a class="link link--icon" href="#">
                    <i class="icon icon-close-big"></i>
                    <span>Отменить фильтры</span>
                </a>
            </div>
        </div>
    </div>
</div>
        </div>
        <div class="cards cards_home">
          <div class="box-none">
            <div class="text-none">
              <p>У пользователя пока что нет активных объявлений</p>
              <p>Проверьте пожалуйста другие вкладки.</p>
              <p>Объявление активно 28 дней после его создания. Если вы создали объявление ранее этого срока, то проверьте вкладку "Архивные". Вы всегда можете снова аткивировать объявление.</p>
            </div>
          </div>
          <div>
            <div class="subtitle-none">Возможно, вас заинтересуют эти объявления:</div>
            <div class="cards-inner d-flex flex-wrap">
              
              <div class="card-item card-item_template">
                <div class="card-item-inner">
                  <span class="card-item__mark mark-service">Service</span>

                  <div class="card-item__img-wrap">
                    <a class="card-item__img-link card-item__images" href="#">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                    </a>
                    <a class="card-item__favorites-btn" href="#"></a>
                  </div>
                  <div class="card-item__location">
                    <i class="icon-location"></i>
                    <a class="card-item__location-text" href="#">Munchen</a>
                  </div>
                  <div class="card-item__date"><i class="icon-clock-fatt"></i>
                    <div class="card-item__date-content"><span class="card-item__date-title">Дата
                        события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                  </div>
                  <div class="card-item__reward"><i class="icon-reward"></i>
                    <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$ </span></div>
                  </div><div class="card-item__title">Energie sparen: Tipps für Tipps für</div>
                  <div class="card-item__short-desc">Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen
                    Schiffscontainer Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen Schiffscontainer
                    ramm</div><div class="card-item__cat">Documents</div>
                  <div class="card-item__company d-flex justify-content-between"><a class="card-item__company-title" href="#"><i class="icon-team"> </i><span class="card-item__company-title-text">Wie es ablaufen
                        könnte</span></a>
                    <div class="card-item__company-content"><i class="icon-top"> </i><span class="card-item__company-date">23.03.21</span><i class="card-item__company-time">16:00</i>
                    </div>
                  </div>
                  <div class="card-item-info">
                    <div class="card-item__location d-flex align-items-center"> <i class="icon-location"> </i><a class="card-item__location-text" href="#">Munchen </a></div>
                    <div class="card-item__date d-flex"><i class="icon-clock-fatt"></i>
                      <div class="card-item__date-content"><span class="card-item__date-title">Дата
                          события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                    </div>
                    <div class="card-item__reward d-flex"> <i class="icon-reward"></i>
                      <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$</span></div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="card-item card-item_template">
                <div class="card-item-inner">
                  <span class="card-item__mark mark-service">Service</span>

                  <div class="card-item__img-wrap">
                    <a class="card-item__img-link card-item__images" href="#">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                    </a>
                    <a class="card-item__favorites-btn" href="#"></a>
                  </div>
                  <div class="card-item__location">
                    <i class="icon-location"></i>
                    <a class="card-item__location-text" href="#">Munchen</a>
                  </div>
                  <div class="card-item__date"><i class="icon-clock-fatt"></i>
                    <div class="card-item__date-content"><span class="card-item__date-title">Дата
                        события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                  </div>
                  <div class="card-item__reward"><i class="icon-reward"></i>
                    <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$ </span></div>
                  </div><div class="card-item__title">Energie sparen: Tipps für Tipps für</div>
                  <div class="card-item__short-desc">Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen
                    Schiffscontainer Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen Schiffscontainer
                    ramm</div><div class="card-item__cat">Documents</div>
                  <div class="card-item__company d-flex justify-content-between"><a class="card-item__company-title" href="#"><i class="icon-team"> </i><span class="card-item__company-title-text">Wie es ablaufen
                        könnte</span></a>
                    <div class="card-item__company-content"><i class="icon-top"> </i><span class="card-item__company-date">23.03.21</span><i class="card-item__company-time">16:00</i>
                    </div>
                  </div>
                  <div class="card-item-info">
                    <div class="card-item__location d-flex align-items-center"> <i class="icon-location"> </i><a class="card-item__location-text" href="#">Munchen </a></div>
                    <div class="card-item__date d-flex"><i class="icon-clock-fatt"></i>
                      <div class="card-item__date-content"><span class="card-item__date-title">Дата
                          события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                    </div>
                    <div class="card-item__reward d-flex"> <i class="icon-reward"></i>
                      <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$</span></div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="card-item card-item_paid">
                <div class="card-item-inner">
                  <span class="card-item__mark mark-service">Service</span>

                  <div class="card-item__img-wrap">
                    <a class="card-item__img-link card-item__images" href="#">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                    </a>
                    <a class="card-item__favorites-btn" href="#"></a>
                  </div>
                  <div class="card-item__location">
                    <i class="icon-location"></i>
                    <a class="card-item__location-text" href="#">Munchen</a>
                  </div>
                  <div class="card-item__date"><i class="icon-clock-fatt"></i>
                    <div class="card-item__date-content"><span class="card-item__date-title">Дата
                        события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                  </div>
                  <div class="card-item__reward"><i class="icon-reward"></i>
                    <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$ </span></div>
                  </div><div class="card-item__title">Energie sparen: Tipps für Tipps für</div>
                  <div class="card-item__short-desc">Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen
                    Schiffscontainer Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen Schiffscontainer
                    ramm</div><div class="card-item__cat">Documents</div>
                  <div class="card-item__company d-flex justify-content-between"><a class="card-item__company-title" href="#"><i class="icon-team"> </i><span class="card-item__company-title-text">Wie es ablaufen
                        könnte</span></a>
                    <div class="card-item__company-content"><i class="icon-top"> </i><span class="card-item__company-date">23.03.21</span><i class="card-item__company-time">16:00</i>
                    </div>
                  </div>
                  <div class="card-item-info">
                    <div class="card-item__location d-flex align-items-center"> <i class="icon-location"> </i><a class="card-item__location-text" href="#">Munchen </a></div>
                    <div class="card-item__date d-flex"><i class="icon-clock-fatt"></i>
                      <div class="card-item__date-content"><span class="card-item__date-title">Дата
                          события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                    </div>
                    <div class="card-item__reward d-flex"> <i class="icon-reward"></i>
                      <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$</span></div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="card-item card-item_template">
                <div class="card-item-inner">
                  <span class="card-item__mark mark-service">Service</span>

                  <div class="card-item__img-wrap">
                    <a class="card-item__img-link card-item__images" href="#">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                    </a>
                    <a class="card-item__favorites-btn" href="#"></a>
                  </div>
                  <div class="card-item__location">
                    <i class="icon-location"></i>
                    <a class="card-item__location-text" href="#">Munchen</a>
                  </div>
                  <div class="card-item__date"><i class="icon-clock-fatt"></i>
                    <div class="card-item__date-content"><span class="card-item__date-title">Дата
                        события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                  </div>
                  <div class="card-item__reward"><i class="icon-reward"></i>
                    <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$ </span></div>
                  </div><div class="card-item__title">Energie sparen: Tipps für Tipps für</div>
                  <div class="card-item__short-desc">Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen
                    Schiffscontainer Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen Schiffscontainer
                    ramm</div><div class="card-item__cat">Documents</div>
                  <div class="card-item__company d-flex justify-content-between"><a class="card-item__company-title" href="#"><i class="icon-team"> </i><span class="card-item__company-title-text">Wie es ablaufen
                        könnte</span></a>
                    <div class="card-item__company-content"><i class="icon-top"> </i><span class="card-item__company-date">23.03.21</span><i class="card-item__company-time">16:00</i>
                    </div>
                  </div>
                  <div class="card-item-info">
                    <div class="card-item__location d-flex align-items-center"> <i class="icon-location"> </i><a class="card-item__location-text" href="#">Munchen </a></div>
                    <div class="card-item__date d-flex"><i class="icon-clock-fatt"></i>
                      <div class="card-item__date-content"><span class="card-item__date-title">Дата
                          события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                    </div>
                    <div class="card-item__reward d-flex"> <i class="icon-reward"></i>
                      <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$</span></div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="card-item card-item_template">
                <div class="card-item-inner">
                  <span class="card-item__mark mark-service">Service</span>

                  <div class="card-item__img-wrap">
                    <a class="card-item__img-link card-item__images" href="#">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                    </a>
                    <a class="card-item__favorites-btn" href="#"></a>
                  </div>
                  <div class="card-item__location">
                    <i class="icon-location"></i>
                    <a class="card-item__location-text" href="#">Munchen</a>
                  </div>
                  <div class="card-item__date"><i class="icon-clock-fatt"></i>
                    <div class="card-item__date-content"><span class="card-item__date-title">Дата
                        события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                  </div>
                  <div class="card-item__reward"><i class="icon-reward"></i>
                    <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$ </span></div>
                  </div><div class="card-item__title">Energie sparen: Tipps für Tipps für</div>
                  <div class="card-item__short-desc">Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen
                    Schiffscontainer Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen Schiffscontainer
                    ramm</div><div class="card-item__cat">Documents</div>
                  <div class="card-item__company d-flex justify-content-between"><a class="card-item__company-title" href="#"><i class="icon-team"> </i><span class="card-item__company-title-text">Wie es ablaufen
                        könnte</span></a>
                    <div class="card-item__company-content"><i class="icon-top"> </i><span class="card-item__company-date">23.03.21</span><i class="card-item__company-time">16:00</i>
                    </div>
                  </div>
                  <div class="card-item-info">
                    <div class="card-item__location d-flex align-items-center"> <i class="icon-location"> </i><a class="card-item__location-text" href="#">Munchen </a></div>
                    <div class="card-item__date d-flex"><i class="icon-clock-fatt"></i>
                      <div class="card-item__date-content"><span class="card-item__date-title">Дата
                          события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                    </div>
                    <div class="card-item__reward d-flex"> <i class="icon-reward"></i>
                      <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$</span></div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="card-item card-item_template">
                <div class="card-item-inner">
                  <span class="card-item__mark mark-service">Service</span>

                  <div class="card-item__img-wrap">
                    <a class="card-item__img-link card-item__images" href="#">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                    </a>
                    <a class="card-item__favorites-btn" href="#"></a>
                  </div>
                  <div class="card-item__location">
                    <i class="icon-location"></i>
                    <a class="card-item__location-text" href="#">Munchen</a>
                  </div>
                  <div class="card-item__date"><i class="icon-clock-fatt"></i>
                    <div class="card-item__date-content"><span class="card-item__date-title">Дата
                        события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                  </div>
                  <div class="card-item__reward"><i class="icon-reward"></i>
                    <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$ </span></div>
                  </div><div class="card-item__title">Energie sparen: Tipps für Tipps für</div>
                  <div class="card-item__short-desc">Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen
                    Schiffscontainer Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen Schiffscontainer
                    ramm</div><div class="card-item__cat">Documents</div>
                  <div class="card-item__company d-flex justify-content-between"><a class="card-item__company-title" href="#"><i class="icon-team"> </i><span class="card-item__company-title-text">Wie es ablaufen
                        könnte</span></a>
                    <div class="card-item__company-content"><i class="icon-top"> </i><span class="card-item__company-date">23.03.21</span><i class="card-item__company-time">16:00</i>
                    </div>
                  </div>
                  <div class="card-item-info">
                    <div class="card-item__location d-flex align-items-center"> <i class="icon-location"> </i><a class="card-item__location-text" href="#">Munchen </a></div>
                    <div class="card-item__date d-flex"><i class="icon-clock-fatt"></i>
                      <div class="card-item__date-content"><span class="card-item__date-title">Дата
                          события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                    </div>
                    <div class="card-item__reward d-flex"> <i class="icon-reward"></i>
                      <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$</span></div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="card-item card-item_template">
                <div class="card-item-inner">
                  <span class="card-item__mark mark-service">Service</span>

                  <div class="card-item__img-wrap">
                    <a class="card-item__img-link card-item__images" href="#">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                    </a>
                    <a class="card-item__favorites-btn" href="#"></a>
                  </div>
                  <div class="card-item__location">
                    <i class="icon-location"></i>
                    <a class="card-item__location-text" href="#">Munchen</a>
                  </div>
                  <div class="card-item__date"><i class="icon-clock-fatt"></i>
                    <div class="card-item__date-content"><span class="card-item__date-title">Дата
                        события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                  </div>
                  <div class="card-item__reward"><i class="icon-reward"></i>
                    <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$ </span></div>
                  </div><div class="card-item__title">Energie sparen: Tipps für Tipps für</div>
                  <div class="card-item__short-desc">Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen
                    Schiffscontainer Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen Schiffscontainer
                    ramm</div><div class="card-item__cat">Documents</div>
                  <div class="card-item__company d-flex justify-content-between"><a class="card-item__company-title" href="#"><i class="icon-team"> </i><span class="card-item__company-title-text">Wie es ablaufen
                        könnte</span></a>
                    <div class="card-item__company-content"><i class="icon-top"> </i><span class="card-item__company-date">23.03.21</span><i class="card-item__company-time">16:00</i>
                    </div>
                  </div>
                  <div class="card-item-info">
                    <div class="card-item__location d-flex align-items-center"> <i class="icon-location"> </i><a class="card-item__location-text" href="#">Munchen </a></div>
                    <div class="card-item__date d-flex"><i class="icon-clock-fatt"></i>
                      <div class="card-item__date-content"><span class="card-item__date-title">Дата
                          события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                    </div>
                    <div class="card-item__reward d-flex"> <i class="icon-reward"></i>
                      <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$</span></div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="card-item card-item_template">
                <div class="card-item-inner">
                  <span class="card-item__mark mark-service">Service</span>

                  <div class="card-item__img-wrap">
                    <a class="card-item__img-link card-item__images" href="#">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                    </a>
                    <a class="card-item__favorites-btn" href="#"></a>
                  </div>
                  <div class="card-item__location">
                    <i class="icon-location"></i>
                    <a class="card-item__location-text" href="#">Munchen</a>
                  </div>
                  <div class="card-item__date"><i class="icon-clock-fatt"></i>
                    <div class="card-item__date-content"><span class="card-item__date-title">Дата
                        события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                  </div>
                  <div class="card-item__reward"><i class="icon-reward"></i>
                    <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$ </span></div>
                  </div><div class="card-item__title">Energie sparen: Tipps für Tipps für</div>
                  <div class="card-item__short-desc">Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen
                    Schiffscontainer Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen Schiffscontainer
                    ramm</div><div class="card-item__cat">Documents</div>
                  <div class="card-item__company d-flex justify-content-between"><a class="card-item__company-title" href="#"><i class="icon-team"> </i><span class="card-item__company-title-text">Wie es ablaufen
                        könnte</span></a>
                    <div class="card-item__company-content"><i class="icon-top"> </i><span class="card-item__company-date">23.03.21</span><i class="card-item__company-time">16:00</i>
                    </div>
                  </div>
                  <div class="card-item-info">
                    <div class="card-item__location d-flex align-items-center"> <i class="icon-location"> </i><a class="card-item__location-text" href="#">Munchen </a></div>
                    <div class="card-item__date d-flex"><i class="icon-clock-fatt"></i>
                      <div class="card-item__date-content"><span class="card-item__date-title">Дата
                          события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                    </div>
                    <div class="card-item__reward d-flex"> <i class="icon-reward"></i>
                      <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$</span></div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="card-item card-item_template">
                <div class="card-item-inner">
                  <span class="card-item__mark mark-service">Service</span>

                  <div class="card-item__img-wrap">
                    <a class="card-item__img-link card-item__images" href="#">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                    </a>
                    <a class="card-item__favorites-btn" href="#"></a>
                  </div>
                  <div class="card-item__location">
                    <i class="icon-location"></i>
                    <a class="card-item__location-text" href="#">Munchen</a>
                  </div>
                  <div class="card-item__date"><i class="icon-clock-fatt"></i>
                    <div class="card-item__date-content"><span class="card-item__date-title">Дата
                        события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                  </div>
                  <div class="card-item__reward"><i class="icon-reward"></i>
                    <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$ </span></div>
                  </div><div class="card-item__title">Energie sparen: Tipps für Tipps für</div>
                  <div class="card-item__short-desc">Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen
                    Schiffscontainer Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen Schiffscontainer
                    ramm</div><div class="card-item__cat">Documents</div>
                  <div class="card-item__company d-flex justify-content-between"><a class="card-item__company-title" href="#"><i class="icon-team"> </i><span class="card-item__company-title-text">Wie es ablaufen
                        könnte</span></a>
                    <div class="card-item__company-content"><i class="icon-top"> </i><span class="card-item__company-date">23.03.21</span><i class="card-item__company-time">16:00</i>
                    </div>
                  </div>
                  <div class="card-item-info">
                    <div class="card-item__location d-flex align-items-center"> <i class="icon-location"> </i><a class="card-item__location-text" href="#">Munchen </a></div>
                    <div class="card-item__date d-flex"><i class="icon-clock-fatt"></i>
                      <div class="card-item__date-content"><span class="card-item__date-title">Дата
                          события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                    </div>
                    <div class="card-item__reward d-flex"> <i class="icon-reward"></i>
                      <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$</span></div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="card-item card-item_template">
                <div class="card-item-inner">
                  <span class="card-item__mark mark-service">Service</span>

                  <div class="card-item__img-wrap">
                    <a class="card-item__img-link card-item__images" href="#">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                    </a>
                    <a class="card-item__favorites-btn" href="#"></a>
                  </div>
                  <div class="card-item__location">
                    <i class="icon-location"></i>
                    <a class="card-item__location-text" href="#">Munchen</a>
                  </div>
                  <div class="card-item__date"><i class="icon-clock-fatt"></i>
                    <div class="card-item__date-content"><span class="card-item__date-title">Дата
                        события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                  </div>
                  <div class="card-item__reward"><i class="icon-reward"></i>
                    <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$ </span></div>
                  </div><div class="card-item__title">Energie sparen: Tipps für Tipps für</div>
                  <div class="card-item__short-desc">Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen
                    Schiffscontainer Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen Schiffscontainer
                    ramm</div><div class="card-item__cat">Documents</div>
                  <div class="card-item__company d-flex justify-content-between"><a class="card-item__company-title" href="#"><i class="icon-team"> </i><span class="card-item__company-title-text">Wie es ablaufen
                        könnte</span></a>
                    <div class="card-item__company-content"><i class="icon-top"> </i><span class="card-item__company-date">23.03.21</span><i class="card-item__company-time">16:00</i>
                    </div>
                  </div>
                  <div class="card-item-info">
                    <div class="card-item__location d-flex align-items-center"> <i class="icon-location"> </i><a class="card-item__location-text" href="#">Munchen </a></div>
                    <div class="card-item__date d-flex"><i class="icon-clock-fatt"></i>
                      <div class="card-item__date-content"><span class="card-item__date-title">Дата
                          события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                    </div>
                    <div class="card-item__reward d-flex"> <i class="icon-reward"></i>
                      <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$</span></div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="card-item card-item_template">
                <div class="card-item-inner">
                  <span class="card-item__mark mark-service">Service</span>

                  <div class="card-item__img-wrap">
                    <a class="card-item__img-link card-item__images" href="#">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                    </a>
                    <a class="card-item__favorites-btn" href="#"></a>
                  </div>
                  <div class="card-item__location">
                    <i class="icon-location"></i>
                    <a class="card-item__location-text" href="#">Munchen</a>
                  </div>
                  <div class="card-item__date"><i class="icon-clock-fatt"></i>
                    <div class="card-item__date-content"><span class="card-item__date-title">Дата
                        события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                  </div>
                  <div class="card-item__reward"><i class="icon-reward"></i>
                    <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$ </span></div>
                  </div><div class="card-item__title">Energie sparen: Tipps für Tipps für</div>
                  <div class="card-item__short-desc">Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen
                    Schiffscontainer Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen Schiffscontainer
                    ramm</div><div class="card-item__cat">Documents</div>
                  <div class="card-item__company d-flex justify-content-between"><a class="card-item__company-title" href="#"><i class="icon-team"> </i><span class="card-item__company-title-text">Wie es ablaufen
                        könnte</span></a>
                    <div class="card-item__company-content"><i class="icon-top"> </i><span class="card-item__company-date">23.03.21</span><i class="card-item__company-time">16:00</i>
                    </div>
                  </div>
                  <div class="card-item-info">
                    <div class="card-item__location d-flex align-items-center"> <i class="icon-location"> </i><a class="card-item__location-text" href="#">Munchen </a></div>
                    <div class="card-item__date d-flex"><i class="icon-clock-fatt"></i>
                      <div class="card-item__date-content"><span class="card-item__date-title">Дата
                          события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                    </div>
                    <div class="card-item__reward d-flex"> <i class="icon-reward"></i>
                      <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$</span></div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="card-item card-item_template">
                <div class="card-item-inner">
                  <span class="card-item__mark mark-service">Service</span>

                  <div class="card-item__img-wrap">
                    <a class="card-item__img-link card-item__images" href="#">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                      <img class="card-item__img" src="img/componets/cards/card.png" alt="Card">
                    </a>
                    <a class="card-item__favorites-btn" href="#"></a>
                  </div>
                  <div class="card-item__location">
                    <i class="icon-location"></i>
                    <a class="card-item__location-text" href="#">Munchen</a>
                  </div>
                  <div class="card-item__date"><i class="icon-clock-fatt"></i>
                    <div class="card-item__date-content"><span class="card-item__date-title">Дата
                        события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                  </div>
                  <div class="card-item__reward"><i class="icon-reward"></i>
                    <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$ </span></div>
                  </div><div class="card-item__title">Energie sparen: Tipps für Tipps für</div>
                  <div class="card-item__short-desc">Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen
                    Schiffscontainer Wie es ablaufen könnte, wenn ein Segelschiff auf hoher See einen Schiffscontainer
                    ramm</div><div class="card-item__cat">Documents</div>
                  <div class="card-item__company d-flex justify-content-between"><a class="card-item__company-title" href="#"><i class="icon-team"> </i><span class="card-item__company-title-text">Wie es ablaufen
                        könnte</span></a>
                    <div class="card-item__company-content"><i class="icon-top"> </i><span class="card-item__company-date">23.03.21</span><i class="card-item__company-time">16:00</i>
                    </div>
                  </div>
                  <div class="card-item-info">
                    <div class="card-item__location d-flex align-items-center"> <i class="icon-location"> </i><a class="card-item__location-text" href="#">Munchen </a></div>
                    <div class="card-item__date d-flex"><i class="icon-clock-fatt"></i>
                      <div class="card-item__date-content"><span class="card-item__date-title">Дата
                          события:</span><span class="card-item__date-text">23.05.20 <i class="card-item__date-text-time">16:00</i></span></div>
                    </div>
                    <div class="card-item__reward d-flex"> <i class="icon-reward"></i>
                      <div class="card-item__reward-content"><span class="card-item__reward-title">Вознаграждение:</span><span class="card-item__reward-text">1200$</span></div>
                    </div>
                  </div>
                </div>
              </div>
              
            </div>
          </div>
        </div>
      </div>
      
      
<aside class="d-none d-lg-block cards-filter-wrapper col-12 col-lg-3">
	<div class="post-user-wrapper">
		<div class="build-block-one">
			<div class="post-user d-flex align-items-center">
				<a class="post-user__img-link" href="">
					<div class="post-user__wrap">
						<img class="post-user__img" src="img/componets/post/avatar.jpg" alt="User">
					</div>
					<i class="icon-user"></i>
				</a>
				<div class="post-user__info">
					<a class="post-user__name text-crop-2" href="#">Suchen Technology GmbH</a>
					<span class="post-user__status">Онлайн в 16:45</span>
				</div>
			</div>
			<div class="post-user__raiting-wrapper d-flex align-items-center">
				<div class="post-user__grade">5.0</div>
				<div class="post-user__raiting"><a class="post-user__raiting-text" href="/rates.php">
						<div class="rating-result d-flex">
							<i class="icon-star"></i>
							<i class="icon-star"></i>
							<i class="icon-star"></i>
							<i class="icon-star-light"></i>
							<i class="icon-star-light"></i>
						</div>
						<span class="link link--dashed text-crop post-text-evaluation">10 оценок</span>
					</a>
				</div>
			</div>
			<div class="post-user_cards">
				<div><a class="post-user_cards-link" href="#">7 активных объявлений </a></div>
				<div><a class="post-user_cards-link" href="#">23 активных объявлений</a></div>
			</div>
			<div class="notice-wrapper">
				<a class="post-phone-link dashed-icon dashed-icon-green card-phone-link_inline iam" href="#">
					<i class="icon-phone"> </i>
					<span class="post-phone-link__text">+44 787 123 45 67</span>
				</a>
				<div class="notice-content">
					<a class="notice-close-btn">
						<i class="icon-close"></i>
					</a>
					<div class="notice-text">Вы не можете позвонить сами себе</div>
				</div>
			</div>

		</div>

		<div class="build-block-two">
			<a class="post-user__location" href="#">
				<i class="icon-location me-2"></i>
				<span class="post-user__location-text">60326 Deutschland Frankfurt am Main </span>
			</a>
			<div class="post-user__opening-hours">
				<i class="icon-clock-fatt me-1"></i>
				<span class="post-user__opening-hours-text">Mo - Sa: 10:00 - 18:30</span>
			</div>

			<div class="post-user__site-wrap">
				<a class="post-user__site text-crop link-green" href="#">www.suchen.expert</a>
			</div>


			<div class="post-phone-wrapper">
				<div class="notice-wrapper">
					<a class="post-letter-link btn-border btn-border-green iam" href="#">
						<span class="post-phone-link__text">Написать сообщение</span>
					</a>
					<div class="notice-content">
						<a class="notice-close-btn">
							<i class="icon-close"></i>
						</a>
						<div class="notice-text">Вы не можете написать сообщение сами себе</div>
					</div>
				</div>
			</div>
			<div class="post-user__docs-wrap">
				<a class="post-user__docs link link--dashed" href="/legallinfo.php">Legallinfo Description</a>
			</div>
		</div>

		<div class="build-block-three">
			<div class="post-user__date">Действует с: 30.08.2022</div>

			<div class="notice-wrapper"><a class="iam post-user__subscribe-link d-flex align-items-center justify-content-center" href="#"><i class="icon-flag-down"> </i><span class="post-user__subscribe-link-text">Подписаться</span></a>
				<div class="notice-content"> <a class="notice-close-btn"><i class="icon-close"></i></a>
					<div class="notice-text">Вы не можете подписаться сами на себя</div>
				</div>
			</div>

		</div>
	</div>

	<div class="promo promo_aside sticky-top">
		<a class="promo__link" href="#">
			<img class="promo__img" src="img/componets/ads/promo.png" alt="Promo">
		</a>
	</div>
</aside>



    </main>
  </div>
</div>
    </div>
  </div>
  <button class="go-top" id="go-top">
	<span class="go-top-inner d-flex align-items-center justify-content-center"><i class="icon-arrow-up"></i></span>
</button>
</div>
<footer>
	<div class="container">
		<div class="footer-inner">
			<div class="footer-info switcher-wrapper d-flex flex-column justify-content-between align-items-end"><a class="site-switcher-link d-flex align-items-center justify-content-between" href="#" data-bs-toggle="collapse" role="button" data-bs-target="#language-switcher" aria-controls="language-switcher" aria-expanded="false" aria-label="Переключатель языка"> <img class="language-switcher-icon" src="img/icons/en.svg" alt="English"><span class="dashed-text">English
					</span><i class="icon-chevron-down"> </i></a>
				<div class="site-switcher-wrapper collapse" id="language-switcher">
					<ul class="site-switcher-list">
						<li class="site-switcher-list__item"> <a class="site-switcher-list__item-link active d-flex align-items-center" href="#"><img class="site-switcher-list__item-icon" src="img/icons/en.svg" alt="English"><span class="site-switcher-list__item-text">English</span></a></li>
						<li class="site-switcher-list__item"><a class="site-switcher-list__item-link d-flex align-items-center" href="#"> <img class="site-switcher-list__item-icon" src="img/icons/de.svg" alt="Deutsch"><span class="site-switcher-list__item-text">Deutsch</span></a></li>
						<li class="site-switcher-list__item"> <a class="site-switcher-list__item-link d-flex align-items-center" href="#"> <img class="site-switcher-list__item-icon" src="img/icons/ua.svg" alt="Ukraine"><span class="site-switcher-list__item-text">Ukraine</span></a></li>
					</ul>
				</div><a class="logo logo_footer d-none d-lg-block" href="/"><img class="logo-img" src="img/layout/footer/logo-footer.svg" alt="Suchen Expert"></a>
			</div>
			<ul class="footer-list d-flex flex-wrap d-md-block">
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">О компании </a></li>
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Вакансии</a></li>
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Реквизиты</a></li>
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Контакты</a></li>
			</ul>
			<ul class="footer-list footer-list_selected">
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Что делать если ...? </a></li>
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Куда разместить объявление?</a></li>
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Как пользоваться сервисом?</a></li>
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Права и законы</a></li>
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Мобильное приложение</a></li>
			</ul>
			<ul class="footer-list">
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Реклама на сайте </a></li>
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Юридическим лицам</a></li>
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Пользовательское Соглашение</a></li>
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Политика конфиденциальности</a></li>
				<li class="footer-list__item"> <a class="footer-list__item-link" href="#">Информация о файлах cookie </a></li>
			</ul>
		</div>
	</div>
	<div class="footer-copyright">
		<div class="container">
			<div class="d-flex align-items-center justify-content-between">
				<div class="copyright">© Все права защищены - Suchen Technology GmbH - 2020</div>
				<div class="logo-g"> <img class="logo-g__img" src="img/layout/footer/logo_g.svg" alt="Made in Germany"></div>
			</div>
		</div>
	</div><a class="btn-list_m d-flex d-md-none align-item-center justify-content-center site-btn site-btn_green"><i class="btn-list__icon">+</i> <span class="btn-list__text">Place an disclosure</span></a>
</footer>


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