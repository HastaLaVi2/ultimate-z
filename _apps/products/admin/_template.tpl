{**
 * Copyright since 2021 the ultimate z and Contributors
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/OSL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@theultimatez.com so we can send you a copy immediately.
 *
 *}

{extends file="pages/admin/_template.tpl"}
{block name="zPageListTitle"}{zThis z="Product List"}{/block}
{* "New" opens the page form with "This is a product page" switched on *}
{block name="zPageListNewQuery"}?is_product=1{/block}
