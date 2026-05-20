<div>
    <?php if (isset($component)) { $__componentOriginal724b28e5e65212819acb872001ada085 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal724b28e5e65212819acb872001ada085 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-page-header','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Email Settings <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal724b28e5e65212819acb872001ada085)): ?>
<?php $attributes = $__attributesOriginal724b28e5e65212819acb872001ada085; ?>
<?php unset($__attributesOriginal724b28e5e65212819acb872001ada085); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal724b28e5e65212819acb872001ada085)): ?>
<?php $component = $__componentOriginal724b28e5e65212819acb872001ada085; ?>
<?php unset($__componentOriginal724b28e5e65212819acb872001ada085); ?>
<?php endif; ?>
    <div class="max-w-2xl">
        <?php if (isset($component)) { $__componentOriginal355f269f8c510d32b6d9c02a43af6103 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal355f269f8c510d32b6d9c02a43af6103 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-select','data' => ['label' => 'Mail Driver','name' => 'mailDriver','wire:model' => 'mailDriver','options' => ['smtp' => 'SMTP', 'sendmail' => 'Sendmail', 'mailgun' => 'Mailgun']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Mail Driver','name' => 'mailDriver','wire:model' => 'mailDriver','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['smtp' => 'SMTP', 'sendmail' => 'Sendmail', 'mailgun' => 'Mailgun'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal355f269f8c510d32b6d9c02a43af6103)): ?>
<?php $attributes = $__attributesOriginal355f269f8c510d32b6d9c02a43af6103; ?>
<?php unset($__attributesOriginal355f269f8c510d32b6d9c02a43af6103); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal355f269f8c510d32b6d9c02a43af6103)): ?>
<?php $component = $__componentOriginal355f269f8c510d32b6d9c02a43af6103; ?>
<?php unset($__componentOriginal355f269f8c510d32b6d9c02a43af6103); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginalde6ec2c366000a45d20b4a5db26717c7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalde6ec2c366000a45d20b4a5db26717c7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-input','data' => ['label' => 'Host','name' => 'mailHost','wire:model' => 'mailHost']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Host','name' => 'mailHost','wire:model' => 'mailHost']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalde6ec2c366000a45d20b4a5db26717c7)): ?>
<?php $attributes = $__attributesOriginalde6ec2c366000a45d20b4a5db26717c7; ?>
<?php unset($__attributesOriginalde6ec2c366000a45d20b4a5db26717c7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalde6ec2c366000a45d20b4a5db26717c7)): ?>
<?php $component = $__componentOriginalde6ec2c366000a45d20b4a5db26717c7; ?>
<?php unset($__componentOriginalde6ec2c366000a45d20b4a5db26717c7); ?>
<?php endif; ?>
        <div class="grid grid-cols-2 gap-4">
            <?php if (isset($component)) { $__componentOriginalde6ec2c366000a45d20b4a5db26717c7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalde6ec2c366000a45d20b4a5db26717c7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-input','data' => ['label' => 'Port','name' => 'mailPort','type' => 'number','wire:model' => 'mailPort']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Port','name' => 'mailPort','type' => 'number','wire:model' => 'mailPort']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalde6ec2c366000a45d20b4a5db26717c7)): ?>
<?php $attributes = $__attributesOriginalde6ec2c366000a45d20b4a5db26717c7; ?>
<?php unset($__attributesOriginalde6ec2c366000a45d20b4a5db26717c7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalde6ec2c366000a45d20b4a5db26717c7)): ?>
<?php $component = $__componentOriginalde6ec2c366000a45d20b4a5db26717c7; ?>
<?php unset($__componentOriginalde6ec2c366000a45d20b4a5db26717c7); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal355f269f8c510d32b6d9c02a43af6103 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal355f269f8c510d32b6d9c02a43af6103 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-select','data' => ['label' => 'Encryption','name' => 'mailEncryption','wire:model' => 'mailEncryption','options' => ['tls' => 'TLS', 'ssl' => 'SSL']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Encryption','name' => 'mailEncryption','wire:model' => 'mailEncryption','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['tls' => 'TLS', 'ssl' => 'SSL'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal355f269f8c510d32b6d9c02a43af6103)): ?>
<?php $attributes = $__attributesOriginal355f269f8c510d32b6d9c02a43af6103; ?>
<?php unset($__attributesOriginal355f269f8c510d32b6d9c02a43af6103); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal355f269f8c510d32b6d9c02a43af6103)): ?>
<?php $component = $__componentOriginal355f269f8c510d32b6d9c02a43af6103; ?>
<?php unset($__componentOriginal355f269f8c510d32b6d9c02a43af6103); ?>
<?php endif; ?>
        </div>
        <?php if (isset($component)) { $__componentOriginalde6ec2c366000a45d20b4a5db26717c7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalde6ec2c366000a45d20b4a5db26717c7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-input','data' => ['label' => 'Username','name' => 'mailUsername','wire:model' => 'mailUsername']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Username','name' => 'mailUsername','wire:model' => 'mailUsername']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalde6ec2c366000a45d20b4a5db26717c7)): ?>
<?php $attributes = $__attributesOriginalde6ec2c366000a45d20b4a5db26717c7; ?>
<?php unset($__attributesOriginalde6ec2c366000a45d20b4a5db26717c7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalde6ec2c366000a45d20b4a5db26717c7)): ?>
<?php $component = $__componentOriginalde6ec2c366000a45d20b4a5db26717c7; ?>
<?php unset($__componentOriginalde6ec2c366000a45d20b4a5db26717c7); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginalde6ec2c366000a45d20b4a5db26717c7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalde6ec2c366000a45d20b4a5db26717c7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-input','data' => ['label' => 'Password','name' => 'mailPassword','type' => 'password','wire:model' => 'mailPassword']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Password','name' => 'mailPassword','type' => 'password','wire:model' => 'mailPassword']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalde6ec2c366000a45d20b4a5db26717c7)): ?>
<?php $attributes = $__attributesOriginalde6ec2c366000a45d20b4a5db26717c7; ?>
<?php unset($__attributesOriginalde6ec2c366000a45d20b4a5db26717c7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalde6ec2c366000a45d20b4a5db26717c7)): ?>
<?php $component = $__componentOriginalde6ec2c366000a45d20b4a5db26717c7; ?>
<?php unset($__componentOriginalde6ec2c366000a45d20b4a5db26717c7); ?>
<?php endif; ?>
        <div class="mt-4">
            <?php if (isset($component)) { $__componentOriginalf3ed527ffcc72831c65780b3a161247c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf3ed527ffcc72831c65780b3a161247c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-button','data' => ['wire:click' => 'save']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'save']); ?>Save Settings <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf3ed527ffcc72831c65780b3a161247c)): ?>
<?php $attributes = $__attributesOriginalf3ed527ffcc72831c65780b3a161247c; ?>
<?php unset($__attributesOriginalf3ed527ffcc72831c65780b3a161247c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf3ed527ffcc72831c65780b3a161247c)): ?>
<?php $component = $__componentOriginalf3ed527ffcc72831c65780b3a161247c; ?>
<?php unset($__componentOriginalf3ed527ffcc72831c65780b3a161247c); ?>
<?php endif; ?>
        </div>
    </div>
</div><?php /**PATH D:\jay erp\resources\views\livewire\settings\email-settings.blade.php ENDPATH**/ ?>