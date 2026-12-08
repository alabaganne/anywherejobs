<template>
	<header class="mb-8 max-[540px]:mb-7">
		<h1 class="display text-[length:clamp(32px,3vw,44px)] leading-[1.04] text-balance text-ink-deep"><slot /></h1>
		<p class="mt-4 text-[16px] leading-[1.65] text-pretty text-ink-deep/70">{{ description }}</p>
		<slot name="after" />
	</header>
</template>

<script>
export default {
	props: {
		description: { type: String, required: true },
	},
};
</script>
