var default_meta = {
  title:
    '大力簡訊 - 企業簡訊、簡訊發送、簡訊大量發送最低0.7元、簡訊平台、商務簡訊、免費簡訊、簡訊試用、簡訊服務、廣告簡訊、行銷簡訊',
  content:
    '挑戰全台業界最低價，最便宜的商務簡訊平台。發送越多越便宜，有效發揮每一分錢的效益。市場唯一提供四電信業者及雙機房備援，最快、最穩定的簡訊發送平台。',
  image: 'https://www.sms-dz1952888.com/img/share.jpg',
};

export function GetMetaData(title, content, image) {
  title = title == '' ? default_meta.title : title;
  return {
    title: title,
    meta: [
      {
        property: 'og:description',
        content: content == '' ? default_meta.content : content,
        vmid: 'og:description',
      },
      {
        property: 'twitter:description',
        content: content == '' ? default_meta.content : content,
        vmid: 'twitter:description',
      },
      {
        property: 'description',
        content: content == '' ? default_meta.content : content,
        vmid: 'description',
      },
      {
        property: 'og:image',
        content: image == '' ? default_meta.image : image,
        vmid: 'og:image',
      },
      {
        property: 'apple-mobile-web-app-title',
        content: title,
        vmid: 'apple-mobile-web-app-title',
      },
      {
        property: 'application-name',
        content: title,
        vmid: 'application-name',
      },
      {
        property: 'og:site_name',
        content: title,
        vmid: 'og:site_name',
      },
      {
        property: 'og:type',
        content: 'website',
        vmid: 'og:type',
      },
      {
        property: 'og:locale',
        content: 'zh_tw',
        vmid: 'og:locale',
      },
    ],
  };
}
