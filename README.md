Этот пакет позволяет использовать PHP 8 атрибуты для декларативного управления поведением методов.

## Регистрация Service Provider
Добавьте провайдер в ваш проект (в Laravel 11 в bootstrap/providers.php, в более ранних — в config/app.php):

```php
Reptily\LaravelAttributes\LaravelAttributesServiceProvider::class,
```

### Интерфейс Атрибута (AttributesInterface)
   Каждый атрибут должен реализовать этот интерфейс, чтобы Middleware знал, какой класс логики (Action) вызвать.

```php
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::TARGET_FUNCTION)]
final class Example implements AttributesInterface
{
    public function __construct(
        public ?string $maxage = null,
    ) {}

    public function actionClass(): string
    {
        return ExampleAction::class;
    }
}

```

### Интерфейс Экшена (ActionInterface)

Класс, содержащий бизнес-логику атрибута.
```php
class ExampleAction implements ActionInterface
{
    public function before(array $params): void
    {
        // Логика до выполнения метода (например, проверка наличия кеша)
        // $params содержит ['maxage' => 3600]
    }

    public function after(array $params): void
    {
        // Логика после выполнения метода (например, сохранение результата в кеш)
    }
}

```

### Использование в Контроллере
Просто добавьте атрибут над методом. Параметры, переданные в конструктор атрибута, будут доступны в методах before и after экшена через массив $params.

```php
class UserController extends Controller
{
    #[Example(maxage: 3600)]
    public function index()
    {
        return view('users.index');
    }
}
```

## Консольные команды
Для быстрого создания пар "Атрибут + Экшен" пакет предоставляет встроенные генераторы.

### Создание атрибута
Чтобы создать новый атрибут и автоматически сгенерировать для него класс логики (экшен), выполните:

```bash
php artisan make:attribute Custom
```

### Создание только экшена
Если вам нужно создать только класс логики отдельно:
```bash
php artisan make:attribute-action CustomAction
```


## Требования
* PHP: 8.0+ 
* Laravel: 8.x, 9.x, 10.x, 11.x