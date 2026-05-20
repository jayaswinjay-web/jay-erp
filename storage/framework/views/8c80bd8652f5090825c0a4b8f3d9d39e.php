<div>
    <div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-2xl font-bold text-indigo-600"><?php echo e($stats['total_conversations'] ?? 0); ?></div>
                <div class="text-sm text-gray-500">Total Conversations</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-2xl font-bold text-purple-600"><?php echo e($stats['total_messages'] ?? 0); ?></div>
                <div class="text-sm text-gray-500">Total Messages</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-2xl font-bold text-green-600"><?php echo e($stats['charts_generated'] ?? 0); ?></div>
                <div class="text-sm text-gray-500">Charts Generated</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-2xl font-bold text-blue-600"><?php echo e($stats['actions_executed'] ?? 0); ?></div>
                <div class="text-sm text-gray-500">Actions Executed</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-gray-200">
                <div class="flex items-center justify-between p-4 border-b border-gray-200">
                    <h2 class="text-base font-semibold text-gray-900">Skills</h2>
                    <button wire:click="openSkillForm" class="px-3 py-1.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                        + Add Skill
                    </button>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showSkillForm): ?>
                <div class="p-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-sm font-medium text-gray-900 mb-3"><?php echo e($editingSkillId ? 'Edit Skill' : 'New Skill'); ?></h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Name</label>
                            <input wire:model="skillName" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Description</label>
                            <textarea wire:model="skillDescription" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Category</label>
                            <select wire:model="skillCategory" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                                <option value="sales">Sales</option>
                                <option value="finance">Finance</option>
                                <option value="inventory">Inventory</option>
                                <option value="hr">HR</option>
                                <option value="purchase">Purchase</option>
                                <option value="projects">Projects</option>
                                <option value="manufacturing">Manufacturing</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Triggers (comma separated)</label>
                            <input wire:model="skillTriggers" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500" placeholder="invoice, revenue, sales">
                        </div>
                        <div class="flex items-center gap-2">
                            <input wire:model="skillIsActive" type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm text-gray-700">Active</span>
                        </div>
                        <div class="flex gap-2">
                            <button wire:click="saveSkill" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">Save</button>
                            <button wire:click="$set('showSkillForm', false)" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300">Cancel</button>
                        </div>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="divide-y divide-gray-100 max-h-96 overflow-y-auto">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-4 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium text-gray-900"><?php echo e($skill['name']); ?></div>
                            <div class="text-xs text-gray-500"><?php echo e($skill['category']); ?> - <?php echo e($skill['description']); ?></div>
                            <div class="flex gap-1 mt-1">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ($skill['triggers'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trigger): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="px-1.5 py-0.5 bg-gray-100 text-gray-600 text-xs rounded"><?php echo e($trigger); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button wire:click="toggleSkill('<?php echo e($skill['id']); ?>')" class="w-8 h-4 rounded-full transition-colors <?php echo e($skill['is_active'] ? 'bg-green-500' : 'bg-gray-300'); ?> relative">
                                <span class="w-3 h-3 bg-white rounded-full absolute top-0.5 transition-all <?php echo e($skill['is_active'] ? 'left-4.5' : 'left-0.5'); ?>" style="<?php echo e($skill['is_active'] ? 'left: 18px;' : 'left: 2px;'); ?>"></span>
                            </button>
                            <button wire:click="editSkill('<?php echo e($skill['id']); ?>')" class="p-1 text-gray-400 hover:text-indigo-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                            <button wire:click="deleteSkill('<?php echo e($skill['id']); ?>')" class="p-1 text-gray-400 hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-8 text-center text-gray-400 text-sm">No skills configured</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200">
                <div class="flex items-center justify-between p-4 border-b border-gray-200">
                    <h2 class="text-base font-semibold text-gray-900">Knowledge Templates</h2>
                    <button wire:click="openTemplateForm" class="px-3 py-1.5 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 transition-colors">
                        + Add Template
                    </button>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showTemplateForm): ?>
                <div class="p-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-sm font-medium text-gray-900 mb-3"><?php echo e($editingTemplateId ? 'Edit Template' : 'New Template'); ?></h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Name</label>
                            <input wire:model="templateName" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Description</label>
                            <textarea wire:model="templateDescription" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Type</label>
                            <select wire:model="templateType" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500">
                                <option value="response">Response Template</option>
                                <option value="greeting">Greeting</option>
                                <option value="help">Help Template</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Keywords (comma separated)</label>
                            <input wire:model="templateKeywords" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500" placeholder="help, support, assist">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Response</label>
                            <textarea wire:model="templateResponse" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500"></textarea>
                        </div>
                        <div class="flex gap-2">
                            <button wire:click="saveTemplate" class="px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700">Save</button>
                            <button wire:click="$set('showTemplateForm', false)" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300">Cancel</button>
                        </div>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="divide-y divide-gray-100 max-h-96 overflow-y-auto">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $templates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $template): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-4 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium text-gray-900"><?php echo e($template['name']); ?></div>
                            <div class="text-xs text-gray-500"><?php echo e($template['template_type']); ?></div>
                            <div class="flex gap-1 mt-1">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ($template['content']['keywords'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="px-1.5 py-0.5 bg-purple-50 text-purple-600 text-xs rounded"><?php echo e($kw); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button wire:click="editTemplate('<?php echo e($template['id']); ?>')" class="p-1 text-gray-400 hover:text-purple-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                            <button wire:click="deleteTemplate('<?php echo e($template['id']); ?>')" class="p-1 text-gray-400 hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-8 text-center text-gray-400 text-sm">No templates configured</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH D:\jay erp\resources\views\livewire\anna-ai\settings.blade.php ENDPATH**/ ?>