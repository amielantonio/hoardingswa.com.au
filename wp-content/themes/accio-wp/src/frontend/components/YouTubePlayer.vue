<script setup lang="ts">
import { computed, ref } from 'vue';

// Rendered by blocks/youtube/render.php, which also outputs a poster link as the fallback.
// Autoplay on: the player loads straight away (muted, set in the embed URL).
// Autoplay off: a poster with a play button; the player only loads on click,
// so no YouTube scripts or cookies are loaded until the visitor asks for the video.
// Styles: src/styles/blocks/_youtube.scss

const props = defineProps<{
  videoTitle: string;
  embedUrl: string;
  posterUrl: string;
  fallbackPosterUrl: string;
  autoplay: boolean;
}>();

const isPlaying = ref(props.autoplay);
const poster = ref(props.posterUrl);

// A click is the user's go-ahead, so the video can start with sound.
const playerUrl = computed(() => {
  if (props.autoplay) {
    return props.embedUrl;
  }
  const url = new URL(props.embedUrl);
  url.searchParams.set('autoplay', '1');
  return url.toString();
});

// maxresdefault.jpg is missing on some videos: YouTube then serves a 120px placeholder.
function checkPoster(event: Event): void {
  const img = event.target as HTMLImageElement;
  if (img.naturalWidth <= 120 && poster.value !== props.fallbackPosterUrl) {
    poster.value = props.fallbackPosterUrl;
  }
}

function usePosterFallback(): void {
  poster.value = props.fallbackPosterUrl;
}
</script>

<template>
  <iframe
    v-if="isPlaying"
    class="youtube-block__iframe"
    :src="playerUrl"
    :title="videoTitle"
    allow="
      accelerometer;
      autoplay;
      clipboard-write;
      encrypted-media;
      gyroscope;
      picture-in-picture;
      web-share;
    "
    referrerpolicy="strict-origin-when-cross-origin"
    allowfullscreen
  ></iframe>

  <button v-else type="button" class="youtube-block__poster" @click="isPlaying = true">
    <img
      class="youtube-block__poster-image"
      :src="poster"
      alt=""
      loading="lazy"
      decoding="async"
      @load="checkPoster"
      @error="usePosterFallback"
    />
    <span class="youtube-block__play" aria-hidden="true"></span>
    <span class="sr-only">Play {{ videoTitle }}</span>
  </button>
</template>
