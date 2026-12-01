<?php

namespace App\Livewire;

use App\Services\CatalogService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CatalogFilter extends Component
{
    use WithPagination;

    public ?string $lockedCategory = null;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $brand = '';

    #[Url(as: 'grade', except: '')]
    public string $qualityGrade = '';

    #[Url(as: 'min_price', except: '')]
    public string $minPrice = '';

    #[Url(as: 'max_price', except: '')]
    public string $maxPrice = '';

    #[Url(as: 'in_stock', except: false)]
    public bool $inStockOnly = false;

    #[Url(except: 'featured')]
    public string $sort = CatalogService::SORT_FEATURED;

    /**
     * @param  array<string, mixed>  $initialFilters
     */
    public function mount(?string $lockedCategory = null, array $initialFilters = []): void
    {
        $this->lockedCategory = $lockedCategory;

        if ($lockedCategory !== null) {
            $this->category = $lockedCategory;
        } elseif (! empty($initialFilters['category'])) {
            $this->category = (string) $initialFilters['category'];
        }

        $this->search = (string) ($initialFilters['q'] ?? $this->search);
        $this->brand = (string) ($initialFilters['brand'] ?? $this->brand);
        $this->qualityGrade = (string) ($initialFilters['grade'] ?? $this->qualityGrade);
        $this->minPrice = isset($initialFilters['min_price']) ? (string) $initialFilters['min_price'] : $this->minPrice;
        $this->maxPrice = isset($initialFilters['max_price']) ? (string) $initialFilters['max_price'] : $this->maxPrice;
        $this->inStockOnly = (bool) ($initialFilters['in_stock'] ?? $this->inStockOnly);
        $this->sort = (string) ($initialFilters['sort'] ?? $this->sort);
    }

    public function updated($property): void
    {
        if ($property !== 'page') {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->category = $this->lockedCategory ?? '';
        $this->brand = '';
        $this->qualityGrade = '';
        $this->minPrice = '';
        $this->maxPrice = '';
        $this->inStockOnly = false;
        $this->sort = CatalogService::SORT_FEATURED;
        $this->resetPage();
    }

    public function render(CatalogService $catalog): View
    {
        $filters = array_filter([
            'q' => trim($this->search) !== '' ? trim($this->search) : null,
            'category' => $this->lockedCategory ?? ($this->category !== '' ? $this->category : null),
            'brand' => $this->brand !== '' ? $this->brand : null,
            'grade' => $this->qualityGrade !== '' ? $this->qualityGrade : null,
            'min_price' => is_numeric($this->minPrice) ? (float) $this->minPrice : null,
            'max_price' => is_numeric($this->maxPrice) ? (float) $this->maxPrice : null,
            'in_stock' => $this->inStockOnly ? 1 : null,
            'sort' => $this->sort !== '' ? $this->sort : CatalogService::SORT_FEATURED,
        ], fn ($v) => $v !== null);

        $payload = $catalog->catalogPayload($filters);

        return view('livewire.catalog-filter', [
            'products' => $payload['products'],
            'facets' => $payload['facets'],
            'categories' => $payload['categories'],
        ]);
    }
}
