<div class="panel">
    <h3>{$module->l('Product Booking')}</h3>
    <div class="form-group">
        <label>{$module->l('Enable Booking')}</label>
        <input type="checkbox" name="productbooking_enabled" value="1" {if $booking_enabled}checked{/if}>
    </div>
</div>
