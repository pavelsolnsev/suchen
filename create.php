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
	<!-- <aside class="promo promo_big">
	<a class="promo__link sticky-top" href="#">
		<img class="promo__img" src="img/m-block/aside/promo3.jpg" alt="Promo">
		<span class="promo-mark">Реклама</span>
	</a>
</aside>
 -->
	<div class="main-container">
		<div class="main-wrapper container">
			<main class="page-create form-reg">

	<!-- TITLE PAGE -->
	<h1 class="page-create__title">Создать объявление</h1>
	<form class="form-listing form-js">
		<!-- TYPES -->
		<?php if (true): ?>
			<section class="page-create__wrapper page-create-section">
				<div class="page-create__wrapper-title page-create-title">
					Чтобы создать объявление, выберите его тип
					<span class="title-numbering anim-items">1</span>

				</div>
				<div class="add-drop-types">
					<div class="add-types page-create-col item-container">
						<?php for ($i = 0; $i < 6; $i++): ?>
							<div class="add-types__wrap page-create-wrap">
								<label class="add-types__item page-create-item hovering hovering-head" href="../pages/search.php"
									for="type_add_event_<?php echo $i ?>">
									<input id="type_add_event_<?php echo $i ?>" class="form-check-input" type="radio" name="add_type"
										value="electronics">
									<div class="form-check-label add-types__item-label">
										<div class=" add-types__item-icon page-create-icon">
											<i class="icon-lost"></i>
										</div>
										<span class="add-types__item-name page-create-name">Потерял</span>
									</div>
									<div class="faq-info">Если вы что-то потеряли или у вас украли<div class="decore"></div>
									</div>
								</label>
							</div>
						<?php endfor; ?>
					</div>
					<div class="add-categories item-container" style="display:none;">
						<?php for ($i = 0; $i < 6; $i++): ?>
							<div class="add-category <?php echo ($i != 0 ? 'd-none' : '') ?>">
								<div class="add-category__head">
									<div class="add-category__head-wrap">
										<div class="add-category__head-title">Выберите категорию:</div>
										<span class="add-category__head-subtitle">Часто посещаемые категории</span>
									</div>
									<div class="add-category__head-help d-none d-sm-block" data-bs-toggle="modal"
										data-bs-target="#category_help"><span class="link--dashed-green">Не уверены в правильности выбора
											категории?</span></div>
								</div>
								<div class="add-category__row">
									<div class="add-category__col add-category__col-often">
										<p class="add-category__text d-none">У вас пока отсутствуют часто посещаемые категории</p>
										<?php for ($j = 0; $j < 4; $j++): ?>
											<div class="page-create-wrap">
												<label class="add-category__item page-create-item"
													for="type_add_category_<?php echo $i ?>_<?php echo $j ?>" href="../pages/search.php"
													data-target="type-add-<?php echo ($i + 1); ?>">
													<input id="type_add_category_<?php echo $i ?>_<?php echo $j ?>" class="form-check-input"
														type="radio" name="add_category" value="electronics">
													<div class="form-check-label add-types__item-label">
														<div class="add-category__item-icon page-create-icon">
															<i class="icon-lost"></i>
														</div>
														<span class="add-category__item-name page-create-name">Электроника</span>
													</div>
												</label>
											</div>
										<?php endfor; ?>
									</div>
									<div class="add-category__col add-category__col-column">
										<?php for ($j = 0; $j < 14; $j++): ?>
											<div class="page-create-wrap">
												<label class="add-category__item page-create-item"
													for="type_add_category_<?php echo $i + 4 ?>_<?php echo $j + 4 ?>" href="#">
													<input id="type_add_category_<?php echo $i + 4 ?>_<?php echo $j + 4 ?>" class="form-check-input"
														type="radio" name="add_category" value="electronics">
													<div class="form-check-label">
														<div class="page-create-icon">
															<i class="icon-lost"></i>
														</div>
														<span class="page-create-name">Велосипеды</span>
													</div>
												</label>
											</div>
										<?php endfor; ?>
									</div>
								</div>
								<div class="add-category__head-help mt-3 d-sm-none" data-bs-toggle="modal" data-bs-target="#category_help">
									<span class="link--dashed-green">Не уверены в правильности выбора категории?</span>
								</div>
							</div>
						<?php endfor; ?>
					</div>

					<div class="add-situations item-container" style="display:none;">
						<?php for ($i = 0; $i < 6; $i++): ?>
							<div class="add-situation <?php echo ($i != 0 ? 'd-none' : '') ?>">
								<div class="add-category__head-title">
									Выберите ситуацию:
								</div>
								<div class="add-situations__box">
									<div class="add-situations__col page-create-col">
										<?php for ($j = 0; $j < 3; $j++): ?>
											<div class="page-create-wrap">
												<label for="type_add_situations_<?php echo $i ?>_<?php echo $j ?>"
													class="add-situations__item page-create-item">
													<input id="type_add_situations_<?php echo $i ?>_<?php echo $j ?>" class="form-check-input"
														type="radio" name="add_situations" value="electronics">
													<div class="form-check-label">
														<span class="page-create-name">Пропал человек</span>
													</div>
												</label>
											</div>
										<?php endfor; ?>
									</div>
								</div>
							</div>
						<?php endfor; ?>
					</div>
				</div>
			</section>
		<?php else: ?>
			<section class="page-create__result page-create-section">
				<div class="add-edit-types">
					<div class="add-edit-type___сol">
						<div class="add-edit-type___title mb-1">Тип события:</div>
						<div class="add-edit-type___item"><i class="icon-lost me-1"></i>Потерял</div>
					</div>
					<div class="add-edit-type___сol">
						<div class="add-edit-type___title mb-1">Категория</div>
						<div class="add-edit-type___item"><i class="icon-lost me-1"></i>Ювелирные изделия</div>
					</div>
					<div class="add-edit-type___сol">
						<div class="add-edit-type___title mb-1">Ситуация</div>
						<div class="add-edit-type___item"></i>Украли</div>
					</div>
					<div class="add-edit-type___сol">
						<div class="add-edit-type___title mb-1">Место события:</div>
						<div class="add-edit-type___item">99706, Sondershausen Hauptstraße 39 - Германия</div>
					</div>
				</div>
				<div class="form-reg__type">
					<i class="form-reg__info-icon icon-lock"></i>
					<p>Место события, тип события, категорию и ситуацию нельзя изменить после создания объявления</p>
				</div>
			</section>
		<?php endif; ?>
		<!-- MAP -->

		<section class="page-create__map create-map page-create-section">

			<div class="create-map__title page-create-title">
				Добавьте местоположение
				<span class="title-numbering anim-items">2</span>
			</div>
			<!-- <p class="create-map__subtitle">Поместите маркер на карту, чтобы выбрать область поиска. Обратите внимание на правильное расположение маркера.</p> -->
			<div class="create-map__map">
				<div class="create-map__search form-reg__input input-js-wrap">
					<i class="icon-location"></i>
					<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
							class="path2"></span><span class="path3"></span></i>
					<input class="input-js" type="text" name="add_title" maxlength="75" required=""
						placeholder="Введите город или адрес">
				</div>

				<div class="map-btn map-btn_there d-flex align-items-center justify-content-center">
					<i class="icon-location-crosshairs"></i>
					<span class="location-there__text d-none d-md-block">Моё местоположение</span>
				</div>
				<img src="img/create/map.png" alt="">
			</div>
			<div class="create-map__place">
				<i class="icon-location"></i>
				<div><span>Выбранное местоположение:</span> <span>99706, Sondershausen Hauptstraße 39 - Германия</span></div>
			</div>
			<p class="create-map__info">Если у вас не отображается карта перейдите в настройки браузера или вашего устройства
			</p>
		</section>

		<!-- DESCRIPTION -->
		<section class="create-map__desc create-desc page-create-section">
			<div class="create-desc__title page-create-title">
				Добавьте местоположение
				<span class="title-numbering anim-items">3</span>
			</div>
			<div class="create-desc__box">
				<div class="form-reg__row row align-items-start">
					<div class="form-reg__col col-lg-9">
						<div class="form-reg__name mb-2">Тема сообщения</div>
						<div class="form-reg__input input-js-wrap">
							<div>
								<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
										class="path2"></span><span class="path3"></span></i>
								<input class="char-count-input input-js" type="text" placeholder="Здесь будет заголовок объявления"
									name="add_title" maxlength="75" required="">
								<div class="char-count char-count-body-textarea position-absolute">
									<div class="char-count-max" data-max="Макс. длина 5000 симв.">Макс. длина 5000 симв.</div>
									<div class="char-count-current" data-currentone="Осталось" data-currenttwo="симв.">Осталось
										<span>5000</span> симв.
									</div>
								</div>
							</div>
							<div class="form-reg__input-error validation-message">Пожалуйста, введите тему сообщения</div>
						</div>
					</div>
					<div class="form-reg__col col-lg-3">
						<div class="form-reg__name mb-2">Дата события:</div>
						<div class="form-reg__input form-reg__input-cal">
							<i class="icon-calendar"></i>
							<input class="daterange-single" id="EventDate" name="EventDate" type="datetime" required>
						</div>
					</div>
				</div>
				<div class="form-reg__row row align-items-start">
					<div class="form-reg__col col-lg-12">
						<div class="form-reg__name mb-2">Опишите вашу ситуацию:</div>
						<div class="form-reg__input field-wrapper_textarea input-js-wrap">
							<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
									class="path2"></span><span class="path3"></span></i>
							<textarea class="input-js post-form__text post-form__text-popup char-count-input" name="add_description"
								type="text" placeholder="Здесь будет базовый текст описания. В несколько предложений." maxlength="5000"
								required=""></textarea>
							<i class="icon-textarea field-wrapper-resize"></i>
							<div class="char-count char-count-body-textarea position-absolute">
								<div class="char-count-max" data-max="Макс. длина 5000 симв.">Макс. длина 5000 симв.</div>
								<div class="char-count-current" data-currentone="Осталось" data-currenttwo="симв.">Осталось
									<span>5000</span> симв.
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="form-reg__row row align-items-start">

					<div class="form-reg__col col-lg-2">
						<div class="form-reg__name mb-2">Вознаграждение:</div>
						<div class="form-reg__input form-reg__input-number input-js-wrap" data-text="email">
							<div class="input-container">
								<i class="icon-chevron-down input-arrow-bottom"></i>
								<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
										class="path2"></span><span class="path3"></span></i>
								<input type="text" value="0" class="input-mask-phone input-mask-regular input-js" name="add_title"
									required="" maxlength="7">
								<i class="icon-chevron-up input-arrow-top"></i>
							</div>
							<!-- <div class="form-reg__input-error">Пожалуйста, введите E-mail</div> -->
						</div>
					</div>
					<div class="form-reg__col col-lg-5">
						<div class="form-reg__name form-reg__name-info mb-2">
							Секретная информация:
							<div class="faq-wrap hovering">
								<div class="hovering-block form-reg__name-info faq-info">Пароль должен состоять из восьми или более
									символов латинского алфавита, содержать заглавные и строчные буквы, цифры.<br><br> Для усложнения
									рекомендуем добавить символы и знаки препинания ! @ $ % ^ & * ( ) _ - +</div>
								<i class="hovering-head icon-question-light form-reg__name-icon"></i>
							</div>
						</div>
						<div class="form-reg__input input-js-wrap">
							<div>
								<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
										class="path2"></span><span class="path3"></span></i>
								<input type="text" placeholder="Номер паспорта, VIN..." class="input-js" name="add_title"
									maxlength="30">
							</div>
							<div class="form-reg__input-error">Номер паспорта, VIN...</div>
						</div>
					</div>
					<div class="form-reg__col col-lg-5">
						<div class="form-reg__name mb-2">Телефон для связи</div>
						<div class="form-reg__input input-js-wrap" data-text="phone">
							<div>
								<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
										class="path2"></span><span class="path3"></span></i>
								<input class="input-js input-mask-phone" type="tel" placeholder="Телефон для связи" autocomplete="off"
									class="" name="add_title" maxlength="75">
							</div>
							<div class="form-reg__input-error">Пожалуйста, введите телефон</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- GALLERY -->
		<section class="create-map__gallery create-gallery page-create-section">
			<div class="create-desc__title page-create-title">
				Добавьте местоположение
				<span class="title-numbering anim-items">4</span>
			</div>
			<div class="form-reg__document">
				<!-- block document -->
				<div class="form-reg__download">
					<div class="form-reg__download-block">
						<div class="form-reg__download-wrap">
							<input name="file" type="file" id="input-file" class="form-reg__download-file" multiple>
							<label for="input-file" class="form-reg__download-button">
								<i class="form-reg__download-icon icon-photo"></i>
								<span class="form-reg__download-text">Загрузить файл</span>
							</label>
							<div class="form-reg__download-loaded">
								<span>Загружено <span>7</span> из <span>8</span></span>
								<div class="faq-wrap hovering">
									<div class="faq-info hovering-block">Формат JPG, PNG.<br><br>Максимально допустимый размер одного
										файла 12 Мб.<br><br>Не больше 8 файлов.</div>
									<i class="hovering-head icon-question-light"></i>
								</div>
							</div>
						</div>
						<div>
						</div>
						<div class="form-reg__download-info">
							<i class="icon-circle-exclamation-light"></i>
							<p class="form-reg__download-desc">Пожалуйста, не размещайте изображения, на которых указаны ваши личные
								или чужие данные или серийные номера, т.к. эти данные могут быть использованы в злонамеренных или
								преступных целях.</p>
						</div>
					</div>
					<div class="form-reg__download-list">
						<div class="form-reg__download-img main hovering hovering-head">
							<img src="img/register-corp/down.png" alt="">
							<div>
								<i class="icon-close-big"></i>
							</div>
							<span>Главное</span>
						</div>
						<div class="form-reg__download-img hovering hovering-head">
							<img src="img/register-corp/down.png" alt="">
							<div>
								<i class="icon-close-big"></i>
							</div>
						</div>
						<div class="form-reg__download-img hovering hovering-head">
							<div>
								<i class="icon-close-big"></i>
							</div>
							<img src="img/register-corp/down.png" alt="">
						</div>
						<div class="form-reg__download-img hovering hovering-head">
							<div>
								<i class="icon-close-big"></i>
							</div>
							<img src="img/register-corp/down.png" alt="">
						</div>
						<div class="form-reg__download-img hovering hovering-head">
							<div>
								<i class="icon-close-big"></i>
							</div>
							<img src="img/register-corp/down.png" alt="">
						</div>
						<div class="form-reg__download-img hovering hovering-head">
							<div>
								<i class="icon-close-big"></i>
							</div>
							<img src="img/register-corp/down.png" alt="">
						</div>
						<div class="form-reg__download-img hovering hovering-head">
							<div>
								<i class="icon-close-big"></i>
							</div>
							<img src="img/register-corp/down.png" alt="">
						</div>
						<div class="form-reg__download-img hovering hovering-head">
							<div>
								<i class="icon-close-big"></i>
							</div>
							<img src="img/register-corp/down.png" alt="">
						</div>
						<div class="form-reg__download-img hovering hovering-head">
							<div>
								<i class="icon-close-big"></i>
							</div>
							<img src="img/register-corp/down.png" alt="">
						</div>
						<div class="form-reg__download-img hovering hovering-head">
							<div>
								<i class="icon-close-big"></i>
							</div>
							<img src="img/register-corp/down.png" alt="">
						</div>
						<div class="form-reg__download-img hovering hovering-head">
							<div>
								<i class="icon-close-big"></i>
							</div>
							<img src="img/register-corp/down.png" alt="">
						</div>
					</div>
					<div class="form-reg__download-touch">
						<i class="icon-arrow"></i>
						<p>Перетащите, чтобы изменить порядок.</p>
					</div>
				</div>
				<div class="form-reg__download-none">
					<div>
						<img src="img/register-corp/other.png" alt="">
					</div>
					<p>Если у вас нет фото, будет показано это изображение</p>
				</div>
			</div>
		</section>



		<!-- PROMOTION -->
		<section class="create-map__promotion create-promotion page-create-section">
			<div class="create-desc__title page-create-title">
				Если вы хотите, чтобы ваше объявление увидело больше людей, выберите один из предложенных ниже вариантов (все
				цены с учетом НДС):
				<span class="title-numbering anim-items">5</span>
			</div>
			<div class="create-promotion__box">

				<div class="create-promotion__item d-flex align-items-start">
					<label class="create-promotion__item-label">
						<input class="form-field__check form-check-input" type="checkbox" id="item_1" name="check_privacy">
					</label>
					<div class="form-field__label-check d-flex align-items-start">
						<label class="create-promotion__item-icon" for="item_1">
							<i class="icon-frame"></i>
						</label>
						<div class="create-promotion__item-wrap">
							<div>
								<label for="item_1">Желтая рамка 4.99 €</label>
								<i class="icon-circle-exclamation-light" data-bs-toggle="modal" data-bs-target="#promotionFrame"></i>
							</div>
							<p>В течение 7 дней ваше объявление подсвечивается желтой рамкой. </p>
						</div>
					</div>

					<div class="modal fade create-modal" id="promotionFrame" tabindex="-1" aria-labelledby="promotionFrame"
						aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
						<div class="modal-dialog promotion">
							<div class="modal-content promotion__wrapper">
								<button class="modal-close-btn" type="button" data-bs-dismiss="modal" aria-label="Close">
									<i class="icon-close-big"></i>
								</button>
								<div class="promotion__box">
									<div class="promotion__content">
										<div class="promotion__title">
											<div class="promotion__title-icon"><i class="icon-frame"></i></div>Объявление с желтой рамкой
										</div>
										<p class="promotion__text">Выделите свое объявление с помощью желтой рамки! В списке результатов
											ваша запись будет выделена желтой рамкой. Это привлечет внимание пользователей к вашему объявлению
											и выделит его среди других подобных объявлений.</p>
										<ul class="promotion__list">
											<li>Желтая рамка действительна в течение 7 дней.</li>
											<li>Размещение желтой рамки не продлевает срок действия вашего объявления.</li>
											<li>Вы должны будете своевременно продлить объявление.</li>
										</ul>
										<div class="promotion__img d-md-none"><img src="img/create/promotion-frame.png" alt=""></div>
										<div class="promotion__info">
											<i class="icon-circle-exclamation-light"></i>
											<p>Хорошо работает в сочетании с опцией "Топ" или "Галерея".</p>
										</div>
										<div class="promotion__choice">
											<div class="promotion__price">4.99€</div>
											<button class="promotion__button form-reg__button btn-primary" data-bs-dismiss="modal"
												aria-label="Close">Выбрать</button>
										</div>
									</div>
									<div class="promotion__img d-none d-md-flex"><img src="img/create/promotion-frame.png" alt=""></div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="create-promotion__item d-flex align-items-start">
					<label class="create-promotion__item-label">
						<input class="form-field__check form-check-input" type="checkbox" id="item_2" name="check_privacy">
					</label>
					<div class="form-field__label-check d-flex align-items-start">
						<label class="create-promotion__item-icon" for="item_2">
							<i class="icon-top"></i>
						</label>
						<div class="create-promotion__item-wrap">
							<div>
								<label for="item_2">Top 16.99 €</label>
								<i class="icon-circle-exclamation-light" data-bs-toggle="modal" data-bs-target="#mapPopup"></i>
							</div>
							<p>Объявление будет отображаться в главной галерее на главной странице в течение 7 дней.</p>
						</div>
					</div>

					<div class="modal fade create-modal" id="promotionTop" tabindex="-1" aria-labelledby="promotionTop"
						aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
						<div class="modal-dialog promotion">
							<div class="modal-content promotion__wrapper">
								<button class="modal-close-btn" type="button" data-bs-dismiss="modal" aria-label="Close">
									<i class="icon-close-big"></i>
								</button>
								<div class="promotion__box">
									<div class="promotion__content">
										<div class="promotion__title">
											<div class="promotion__title-icon"><i class="icon-top"></i></div>Объявление с желтой рамкой
										</div>
										<p class="promotion__text">Верхняя запись будет видна сразу и на самом верху! Ваше объявление всегда
											будет появляться на первом или втором месте в списке результаттов в выбраной категории. Это даст
											вашей записи больше просмотров. Если одновременно размещено больше объявлений Top, чем имеется в
											наличии, в объявления будут отображаться в лучайном порядке или поочередно. Примечание: Чтобы
											повыить эффективность объявления, убедитесь, что заголовок и изображение объявления совпадают и
											являються понятными и убедительными.</p>
										<ul class="promotion__list">
											<li>Тоp действителен в течении семи дней.</li>
											<li>Размещение Top не продлевает срок действия вашего объявления.</li>
											<li>Вы должны будете своевременно продлить объявление.</li>
										</ul>
										<div class="promotion__img d-md-none"><img src="img/create/promotion-top.png" alt=""></div>
										<div class="promotion__info">
											<i class="icon-circle-exclamation-light"></i>
											<p>Хорошо работает в сочетании с опцией "Желтая рамка".</p>
										</div>
										<div class="promotion__choice">
											<div class="promotion__price">16.99€</div>
											<button class="promotion__button form-reg__button btn-primary" data-bs-dismiss="modal"
												aria-label="Close">Выбрать</button>
										</div>
									</div>
									<div class="promotion__img d-none d-md-flex"><img src="img/create/promotion-top.png" alt=""></div>
								</div>
							</div>
						</div>
					</div>

				</div>

				<div class="create-promotion__item d-flex align-items-start">
					<label class="create-promotion__item-label">
						<input class="form-field__check form-check-input" type="checkbox" id="item_3" name="check_privacy">
					</label>
					<div class="form-field__label-check d-flex align-items-start">
						<label class="create-promotion__item-icon" for="item_3">
							<i class="icon-galerie"></i>
						</label>
						<div class="create-promotion__item-wrap">
							<div>
								<label for="item_3">Galerie 29.99 €</label>
								<i class="icon-circle-exclamation-light" data-bs-toggle="modal" data-bs-target="#promotionGallery"></i>
							</div>
							<p>Объявление будет отображаться в главной галерее на главной странице в течение 7 дней.</p>
						</div>
					</div>

					<div class="modal fade create-modal" id="promotionGallery" tabindex="-1" aria-labelledby="promotionGallery"
						aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
						<div class="modal-dialog promotion">
							<div class="modal-content promotion__wrapper">
								<button class="modal-close-btn" type="button" data-bs-dismiss="modal" aria-label="Close">
									<i class="icon-close-big"></i>
								</button>
								<div class="promotion__box">
									<div class="promotion__content">
										<div class="promotion__title">
											<div class="promotion__title-icon"><i class="icon-galerie"></i></div>Объявление с желтой рамкой
										</div>
										<p class="promotion__text">Станьте одной из главных запесей со своим объявлением и достигните
											большого количества просмотров! Ваше объявление вращается вместе с другими объявлениями в галерее
											на главной странице. Галерея - это хороший способ привлечь внимание пользователей к вашим
											объявлениям. Он особенно подходит для необычных, срочных предложений или запросов. Если в галерее
											обображается больше объявлений, чем имеется свободных мест, объявления будут воспроизводиться в
											случайном порядке или чередоваться.</p>
										<ul class="promotion__list">
											<li>Размещение на главной галерее будет доступно в течении 7 дней.</li>
											<li>Размещение на главной галерее продлевает срок действия вашего объявления.</li>
											<li>Вы должны будете своевременно продлить объявление.</li>
										</ul>
										<div class="promotion__img d-md-none"><img src="img/create/promotion-gallery.png" alt=""></div>
										<div class="promotion__info">
											<i class="icon-circle-exclamation-light"></i>
											<p>Чтобы повысить эффективность объявления, обязательно используйте убедительный заголовок и
												картинку.</p>
										</div>
										<div class="promotion__choice">
											<div class="promotion__price">29.99€</div>
											<button class="promotion__button form-reg__button btn-primary" data-bs-dismiss="modal"
												aria-label="Close">Выбрать</button>
										</div>
									</div>
									<div class="promotion__img d-none d-md-flex"><img src="img/create/promotion-gallery.png" alt=""></div>
								</div>
							</div>
						</div>
					</div>

				</div>

				<div class="create-promotion__item d-flex align-items-start">
					<label class="switch">
						<input type="checkbox" id="item_4" checked="">
						<span class="slider"></span>
					</label>
					<div class="form-field__label-check d-flex align-items-start">
						<div class="create-promotion__item-wrap">
							<div><label for="item_4">Автопубликация (бесплатно)</label></div>
							<p>Ваше объявление размещается на 14 дней, после чего требуется продление. Вы можете поставить
								автоматическое продление до 28 дней, далее будет необходимо продлевать объявление вручную.</p>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- POLICY -->
		<section class="create-map__policy create-policy page-create-section">

			<div class="form-reg__type">
				<i class="form-reg__info-icon icon-lock"></i>
				<p>Тип события, категорию и ситуацию, а также место события, нельзя будет изменить после создания объявления.
				</p>
			</div>

			<div class="form-reg__info">
				<i class="form-reg__info-icon icon-circle-exclamation-light"></i>
				<p>Если вы потеряли или нашли какой-либо предмет, или если с вами или другим человеком произошел несчастный
					случай, данное уведомление не заменяет обращения в бюро находок или заявления в полицию. Это только поможет
					вам или другим людям быстрее выйти из сложной ситуации. </p>
			</div>

			<div class="form-reg__policy">
				<div class="form-reg__policy-block">
					<div class="form-reg__policy-verif">
						<!-- block robot -->
						<img src="img/register-corp/test2.png" alt="">
					</div>
					<div class="form-reg__policy-wrap">
						<input class="checkbox-js form-field__check form-check-input" type="checkbox" id="check_privacy"
							name="check_privacy">
						<label class="form-field__label-check" for="check_privacy">Да, я принимаю <a class="form-field__label-link"
								href="/Home/Agreements">положения и условия</a>, а также <a class="form-field__label-link"
								href="/Home/Privacy">политику конфиденциальности</a>. </label>
					</div>
				</div>
				<div class="form-reg__send">
					<button class="form-reg__button btn-primary w-100" type="submit" disabled>Опубликовать</button>
					<div class="form-reg__clear dashed-icon dashed-icon-grey"><i
							class="form-reg__clear-icon icon-close"></i><span>Отмена</span></div>
				</div>
			</div>
		</section>
	</form>
</main>

<div class="modal fade" id="category_help" tabindex="-1" aria-labelledby="category_help" aria-hidden="false">
	<div class="modal-dialog category-help">
		<div class="modal-content category-help__wrapper">
			<button class="modal-close-btn" type="button" data-bs-dismiss="modal" aria-label="Close">
				<i class="icon-close-big"></i>
			</button>
			<form class="form-reg form-js category-help__form" action="">
				<div class="category-help__box">
					<div class="category-help__title">Не знаете какую категорию выбрать?</div>
					<div class="category-help__input form-reg__input input-js-wrap">
						<div>
							<i class="form-reg__input-close icon-js icon-x-mark-light"><span class="path1"></span><span
									class="path2"></span><span class="path3"></span></i>
							<input type="text" placeholder="Введите слово" class="input-js" name="add_title" maxlength="75"
								required="">
						</div>
					</div>
					<div class="category-help__content">
						<div class="category-help__info">
							Здесь будет показана подходящая категория
						</div>
						<div class="category-help__list">
							<a href="#" class="category-help__item dashed-icon dashed-icon-green">
								<i class="icon-documents"></i>
								<span>Электроника</span>
							</a>
							<a href="#" class="category-help__item dashed-icon dashed-icon-green">
								<i class="icon-documents"></i>
								<span>Вещи</span>
							</a>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="cancellation" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-xl h-100 d-flex align-items-center mt-0">
		<div class="modal-content modal-cancel pt-64px pb-40px bg-white mx-auto">
			<div class="position-absolute modal-close link link-light-5 cursor-pointer" data-dismiss="modal"><i
					class="fa-light fa-xmark"></i></div>
			<div class="px-40px px-lg-72px">
				<div class="text-align-center mb-3 text-dark-80 text-1">
					Вы уверены, что хотите уйти со страницы?
				</div>
				<div class="text-align-center text-dark-80 text-1">
					Все введеные вами данные будут удалены.
				</div>
				<a href="<?php echo $static; ?>/pages/index.php"
					class="btn btn-primary w-100 py-3 rounded-50px btn-xl mb-40px mt-56px font-weight-500 text-nowrap">Уйти со
					страницы</a>
				<a href="#" class="text-3 align-self-start d-block link link-dashed-dark-4 text-dark-60 text-align-center"
					data-dismiss="modal"><span>Остаться на странице</span></a>
			</div>
		</div>
	</div>
</div>
		</div>
	</div>
	<!-- <aside class="promo promo_big">
	<a class="promo__link sticky-top" href="#">
		<img class="promo__img" src="img/m-block/aside/promo3.jpg" alt="Promo">
		<span class="promo-mark">Реклама</span>
	</a>
</aside>
 -->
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