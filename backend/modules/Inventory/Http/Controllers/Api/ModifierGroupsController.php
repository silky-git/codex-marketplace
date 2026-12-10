<?php

namespace Modules\Inventory\Http\Controllers\Api;

use App\Abstracts\Http\ApiController;
use Modules\Inventory\Models\ModifierGroup;
use Modules\Inventory\Http\Resources\ModifierGroupResource;

class ModifierGroupsController extends ApiController
{
   public function __invoke(ModifierGroup $modifier_group) {

      $modifiers = [];

      $modifier_group = $modifier_group->modifiers;

      foreach ($modifier_group as $modifier) {
          $modifiers[] = $modifier->modifiers;
      }
      
      return ModifierGroupResource::collection($modifiers);

   }
}
