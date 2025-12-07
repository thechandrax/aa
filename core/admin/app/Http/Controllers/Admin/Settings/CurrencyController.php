<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CurrencyRequest;
use App\Models\Currency;
use App\Services\ModalIndexQuey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class CurrencyController extends Controller
{
    public function index(Request $request)
    {
        adminUserHasPermission(permission: 'read');

        $buttons = [
            [
                'label' => __('Rate Refresh'),
                'icon' => 'ph ph-arrow-clockwise',
                'type' => 'link',
                'link' => route('admin.settings.currencies.refresh'),
            ],
        ];

        $currencies = ModalIndexQuey::get(model: Currency::query());

        $columns = [
            [
                'label' => __(key: 'Name'),
                'key' => 'name',
                'header_class' => 'lg:w-[350px]',
                'is_sortable' => true,
            ],
            [
                'label' => __('Code'),
                'key' => 'code',
                'header_class' => 'lg:w-[200px]',
                'is_sortable' => true,
            ],
            [
                'label' => __('Symbol'),
                'key' => 'symbol',
            ],
            [
                'label' => __('Rate'),
                'key' => 'rate',
            ],
            [
                'label' => __('Is Default'),
                'key' => 'is_default',
                'is_sortable' => true,
                'render' => function ($language) {
                    $color = $language->is_default ? 'success' : 'danger';
                    $text = $language->is_default ? __('Yes') : __('No');

                    return '<span class="status '.$color.' capitalize">'.$text.'</span>';
                },
            ],
            [
                'label' => __('Action'),
                'render' => function ($currency) {
                    $action_buttons = [
                        [
                            'label' => __('Make Default'),
                            'icon' => 'ph ph-check',
                            'type' => 'link',
                            'href' => route('admin.settings.currencies.change-default', $currency->id),
                        ],
                        [
                            'label' => __('Edit'),
                            'icon' => 'ph ph-eye',
                            'type' => 'link',
                            'href' => route('admin.settings.currencies.edit', $currency->id),
                        ],
                        [
                            'label' => __('Delete'),
                            'icon' => 'ph ph-trash',
                            'type' => 'delete',
                            'class' => 'form-submit-delete',
                            'href' => route('admin.settings.currencies.destroy', $currency->id),
                        ],
                    ];

                    return view('admin.components.table-action', compact('action_buttons'))->render();
                },
            ],
        ];

        return view('admin.pages.settings.currency.index', compact('currencies', 'columns', 'buttons'));
    }

    public function refresh(Request $request)
    {
        adminUserHasPermission(permission: 'edit');
        $default = Currency::getDefaultCurrency();
        $query = Currency::query()->where('id', '!=', $default->id);
        $count = (clone $query)->count();
        if (! $count) {
            return redirect()->back()->withSuccess(__('No currencies found'));
        }
        $currencies = (clone $query)->pluck('code')->implode(',');

        try {
            $response = Http::get(
                sprintf(
                    'http://api.currencylayer.com/live?access_key=%s&currencies=%s&format=1&source=%s',
                    config('services.currencylayer.access_key'),
                    $currencies,
                    $default->code
                )
            );
            $response = json_decode($response, true);

            if ($response['success'] && $response['quotes'] && is_array($response['quotes'])) {
                $currencies = (clone $query)->get();
                foreach ($currencies as $currency) {
                    $key = $default->code.$currency->code;
                    if (! isset($response['quotes'][$key])) {
                        continue;
                    }
                    $currency->update([
                        'rate' => $response['quotes'][$key],
                    ]);
                }
                Cache::forget('currencies_list');
            } elseif (isset($response['error']) && is_array($response['error']) && isset($response['error']['info'])) {
                throw new \Exception($response['error']['info']);
            } elseif (isset($response['error'])) {
                throw new \Exception($response['error']);
            } else {
                throw new \Exception(__('Unable to update currency rates'));
            }
        } catch (\Exception $exception) {
            return redirect()->back()->withError($exception->getMessage());
        }

        return redirect()->back()->withSuccess(__('Currency rates updated successfully'));
    }

    public function edit(Currency $currency)
    {
        adminUserHasPermission(permission: 'edit');
        $buttons[] = [
            'label' => __('Back'),
            'type' => 'link',
            'link' => route('admin.settings.currencies.index'),
            'icon' => 'ph ph-arrow-clockwise',
        ];

        $default = Currency::getDefaultCurrency();

        $currencies = config('currencies');

        Cache::forget('currencies_list');

        return view('admin.pages.settings.currency.edit', compact('currency', 'buttons', 'default', 'currencies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CurrencyRequest $request, Currency $currency)
    {
        adminUserHasPermission(permission: 'edit');

        $default = Currency::getDefaultCurrency();

        $another = Currency::query()->where('id', '!=', $currency->id)->count();
        if ($default->id == $currency->id) {
            if ($request->is_default != 1) {
                throw ValidationException::withMessages(['is_default' => __('You must set this currency as default')]);
            }
        }

        $params = $request->validated();
        try {
            DB::beginTransaction();

            $currency->update($params);

            if ($params['is_default'] && $another) {
                Currency::query()->where('id', '!=', $currency->id)->update([
                    'is_default' => false,
                ]);
            }

            Cache::forget('currencies_list');
            DB::commit();

            return response()->json([
                'message' => __('Currency updated successfully'),
                'redirect' => route('admin.settings.currencies.index'),
            ]);
        } catch (\Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage()], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Currency $currency)
    {
        adminUserHasPermission(permission: 'delete');
        $default = Currency::getDefaultCurrency();
        if ($default->id == $currency->id) {
            return response()->json('message', __('You must not delete your default currency'));
        }
        try {
            $res = $currency->delete();
            if (! $res) {
                throw new \Exception(__('Unable to delete currency'));
            }
            Cache::forget('currencies_list');

            return response()->json(['message' => 'Currency deleted successfully']);
        } catch (\Exception $exception) {
            return response()->json(['message' => $exception->getMessage()], 400);
        }
    }

    public function changeDefault(Currency $currency)
    {
        adminUserHasPermission(permission: 'edit');
        try {
            DB::beginTransaction();
            Currency::query()->where('is_default', 1)->update([
                'is_default' => false,
            ]);

            $currency->update([
                'is_default' => true,
            ]);
            Cache::forget('currencies_list');
            DB::commit();

            return redirect()->back()->withSuccess(__('Currency updated successfully'));
        } catch (\Exception $exception) {
            DB::rollBack();

            return redirect()->back()->withError($exception->getMessage());
        }
    }
}
