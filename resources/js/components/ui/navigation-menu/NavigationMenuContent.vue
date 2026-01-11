<script setup lang="ts">
import type { NavigationMenuContentEmits, NavigationMenuContentProps } from "reka-ui"
import type { HTMLAttributes } from "vue"
import { reactiveOmit } from "@vueuse/core"
import {
  NavigationMenuContent,
  useForwardPropsEmits,
} from "reka-ui"
import { cn } from "@/lib/utils"

const props = defineProps<NavigationMenuContentProps & { class?: HTMLAttributes["class"] }>()
const emits = defineEmits<NavigationMenuContentEmits>()

const delegatedProps = reactiveOmit(props, "class")

const forwarded = useForwardPropsEmits(delegatedProps, emits)
</script>

<template>
  <NavigationMenuContent
    data-slot="navigation-menu-content"
    v-bind="forwarded"
    :class="cn(
      'data-[motion^=from-]:animate-in data-[motion^=to-]:animate-out data-[motion^=from-]:fade-in data-[motion^=to-]:fade-out data-[motion=from-end]:slide-in-from-right-52 data-[motion=from-start]:slide-in-from-left-52 data-[motion=to-end]:slide-out-to-right-52 data-[motion=to-start]:slide-out-to-left-52 top-0 left-0 w-full p-2 pr-2.5 md:absolute md:w-auto',
      'group-data-[viewport=false]/navigation-menus:bg-popover group-data-[viewport=false]/navigation-menus:text-popover-foreground group-data-[viewport=false]/navigation-menus:data-[state=open]:animate-in group-data-[viewport=false]/navigation-menus:data-[state=closed]:animate-out group-data-[viewport=false]/navigation-menus:data-[state=closed]:zoom-out-95 group-data-[viewport=false]/navigation-menus:data-[state=open]:zoom-in-95 group-data-[viewport=false]/navigation-menus:data-[state=open]:fade-in-0 group-data-[viewport=false]/navigation-menus:data-[state=closed]:fade-out-0 group-data-[viewport=false]/navigation-menus:top-full group-data-[viewport=false]/navigation-menus:mt-1.5 group-data-[viewport=false]/navigation-menus:overflow-hidden group-data-[viewport=false]/navigation-menus:rounded-md group-data-[viewport=false]/navigation-menus:border group-data-[viewport=false]/navigation-menus:shadow group-data-[viewport=false]/navigation-menus:duration-200 **:data-[slot=navigation-menus-link]:focus:ring-0 **:data-[slot=navigation-menus-link]:focus:outline-none',
      props.class,
    )"
  >
    <slot />
  </NavigationMenuContent>
</template>
