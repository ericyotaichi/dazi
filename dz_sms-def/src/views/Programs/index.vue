<template src="./template.html"></template>

<script>
export default {
  name: "Programs",
  data() {
    return {
      points_data: [
        {
          points: 500,
          price: 410,
        },
        {
          points: 3000,
          price: 2460,
        },
        {
          points: 6000,
          price: 4920,
        },
        {
          points: 10000,
          price: 8000,
        },
        {
          points: 20000,
          price: 15600,
        },
        {
          points: 30000,
          price: 22800,
        },
        {
          points: 40000,
          price: 29600,
        },
        {
          points: 50000,
          price: 36400,
        },
        {
          points: 60000,
          price: 43680,
        },
        {
          points: 70000,
          price: 50820,
        },
        {
          points: 80000,
          price: 57920,
        },
        {
          points: 90000,
          price: 64980,
        },
        {
          points: 100000,
          price: 70000,
        },
      ],
    };
  },
  methods: {
    CountCost(item) {
      return (item.price / item.points).toFixed(3);
    },
  },
  filters: {
    formatPrice(value) {
      return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    },
  },
  created() {
    this.$PageInit(this, "計費方式 | 大力簡訊 | 商務簡訊平台");
  },
};
</script>
