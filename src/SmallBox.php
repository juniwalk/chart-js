<?php declare(strict_types=1);

/**
 * @copyright Martin Procházka (c) 2022
 * @license   MIT License
 */

namespace JuniWalk\ChartJS;

use Closure;
use JuniWalk\ChartJS\Enums\Box;
use JuniWalk\Utils\Enums\Color;
use Nette\Application\UI\Control;
use Nette\Bridges\ApplicationLatte\DefaultTemplate;
use Nette\Bridges\ApplicationLatte\Template;

class SmallBox extends Control
{
	public Box $type = Box::Small;
	public ?string $subtitle = null;
	public ?string $icon = null;
	public ?Color $color = null;
	public bool $subtle = false;
	public Closure|string|null $format = null;

	public function __construct(
		public string $title,
		public Closure $callback,
	) {
	}


	public function render(): void
	{
		$template = $this->createTemplate(DefaultTemplate::class);
		$content = $this->createContent($template);

		$template->setFile(__DIR__.'/templates/'.$this->type->value.'.latte');
		$template->setParameters([
			'box'		=> $this,
			'content'	=> $content,
		]);

		$template->render();
	}


	public function type(Box $type): static
	{
		$this->type = $type;
		return $this;
	}


	public function title(string $title): static
	{
		$this->title = $title;
		return $this;
	}


	public function subtitle(?string $subtitle): static
	{
		$this->subtitle = $subtitle;
		return $this;
	}


	public function icon(string $icon): static
	{
		$this->icon = $icon;
		return $this;
	}


	public function color(Color $color, bool $subtle = false): static
	{
		$this->color = $color;
		$this->subtle = $subtle;
		return $this;
	}


	public function format(Closure|string|null $format = null): static
	{
		$this->format = $format;
		return $this;
	}


	protected function createContent(Template $template): string
	{
		$content = ($this->callback)($this, $template);
		$content = match (true) {
			is_string($this->format)	=> sprintf($this->format, $content),
			is_callable($this->format)	=> ($this->format)($content),
			default						=> (string) $content,
		};

		return $content;
	}
}
