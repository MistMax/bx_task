<?
// Подключение пролога Битрикс (инициализация ядра системы)
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

// Установка заголовка страницы
$APPLICATION->SetTitle("AJAX");

// Инициализация JS-библиотек Битрикс, необходимых для работы AJAX
CJSCore::Init(array('ajax'));

// Уникальный идентификатор для AJAX-формы
$sidAjax = 'testAjax';

// Обработка AJAX-запроса
if(isset($_REQUEST['ajax_form']) && $_REQUEST['ajax_form'] == $sidAjax){
   // Очистка буфера вывода для "чистого" AJAX-ответа
   $GLOBALS['APPLICATION']->RestartBuffer();
   
   // Формирование и вывод ответа в формате JSON
   echo CUtil::PhpToJSObject(array(
            'RESULT' => 'HELLO', // Данные для отображения
            'ERROR' => ''        // Сообщение об ошибке (пустое при успехе)
   ));
   
   // Завершение выполнения скрипта после отправки ответа
   die();
}

?>
<!-- Основная структура страницы -->
<div class="group">
   <!-- Блок для отображения результата AJAX-запроса -->
   <div id="block"></div>
   
   <!-- Блок индикатора загрузки -->
   <div id="process">wait ... </div>
</div>

<script>
// Включение режима отладки для Битрикс (вывод отладочной информации)
window.BXDEBUG = true;

/**
 * Функция инициализации AJAX-запроса
 * Скрывает блок с результатом и показывает индикатор загрузки
 */
function DEMOLoad(){
   BX.hide(BX("block"));
   BX.show(BX("process"));
   
   // Отправка AJAX-запроса на текущую страницу
   BX.ajax.loadJSON(
      '<?=$APPLICATION->GetCurPage()?>?ajax_form=<?=$sidAjax?>', // URL с параметрами
      DEMOResponse // Функция-обработчик ответа
   );
}

/**
 * Функция обработки ответа от сервера
 * @param {Object} data - Данные, полученные от сервера
 */
function DEMOResponse (data){
   // Вывод отладочной информации в консоль
   BX.debug('AJAX-DEMOResponse ', data);
   
   // Обновление содержимого блока с результатом
   BX("block").innerHTML = data.RESULT;
   
   // Показ блока с результатом и скрытие индикатора загрузки
   BX.show(BX("block"));
   BX.hide(BX("process"));

   // Генерация пользовательского события
   BX.onCustomEvent(
      BX(BX("block")),
      'DEMOUpdate'
   );
}

// Выполнение кода после полной загрузки DOM
BX.ready(function(){
   /*
   // Пример обработки пользовательского события (закомментирован)
   BX.addCustomEvent(BX("block"), 'DEMOUpdate', function(){
      window.location.href = window.location.href;
   });
   */
   
   // Изначально скрываем оба блока
   BX.hide(BX("block"));
   BX.hide(BX("process"));
   
   // Назначение обработчика клика на элементы с классом 'css_ajax'
   BX.bindDelegate(
      document.body, 
      'click', 
      {className: 'css_ajax' },
      function(e){
         // Кроссбраузерное получение объекта события
         if(!e)
            e = window.event;
         
         // Запуск AJAX-запроса при клике
         DEMOLoad();
         
         // Предотвращение стандартного действия браузера
         return BX.PreventDefault(e);
      }
   );
});
</script>

<!-- Элемент, при клике на который будет выполняться AJAX-запрос -->
<div class="css_ajax">click Me</div>

<?
// Подключение эпилога Битрикс (завершающие операции ядра)
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>