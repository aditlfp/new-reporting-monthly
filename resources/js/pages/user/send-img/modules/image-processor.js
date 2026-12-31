export function blobToFile(blob, fileName) {
  return new File([blob], fileName, {
    type: 'image/jpeg',
    lastModified: Date.now(),
  });
}

export function isImageFromCamera(file) {
  return new Promise((resolve) => {
    const imageUrl = URL.createObjectURL(file);
    const img = new Image();

    img.onload = () => {
      if (!window.EXIF) {
        URL.revokeObjectURL(imageUrl);
        resolve(false);
        return;
      }

      window.EXIF.getData(img, function onExifRead() {
        const dateTimeOriginal = window.EXIF.getTag(this, 'DateTimeOriginal');
        const make = window.EXIF.getTag(this, 'Make');
        const model = window.EXIF.getTag(this, 'Model');
        const software = window.EXIF.getTag(this, 'Software');
        URL.revokeObjectURL(imageUrl);
        resolve(Boolean(dateTimeOriginal || make || model || software));
      });
    };
    img.onerror = () => {
      URL.revokeObjectURL(imageUrl);
      resolve(false);
    };
    img.src = imageUrl;
  });
}

function drawTimestampOverlay(canvas, ctx, locationString, userName, userJob) {
  const now = new Date();
  const timeString = now.toLocaleTimeString('id-ID', {
    hour: '2-digit',
    minute: '2-digit',
    hour12: false,
  });

  const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
  const dateString = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;

  const baseFont = Math.max(canvas.width / 42, 13);
  const timeFont = baseFont * 1.15;
  const dateFont = baseFont * 0.85;
  const locationFont = baseFont * 0.75;
  const nameFont = baseFont * 0.95;
  const jobFont = baseFont * 0.7;
  const padding = baseFont * 0.55;
  const gap = baseFont * 0.35;

  const leftX = padding;
  const rightX = canvas.width - padding;
  const locationY = canvas.height - padding;
  const dateY = locationY - locationFont - gap;
  const timeY = dateY - dateFont - gap;
  const nameY = canvas.height - padding;
  const jobY = nameY - nameFont - gap;

  const bgTop = timeY - timeFont - padding;
  const bgHeight = (Math.max(locationY, nameY) - bgTop) + padding;

  ctx.fillStyle = 'rgba(0, 0, 0, 0.38)';
  ctx.fillRect(0, bgTop, canvas.width, bgHeight);

  ctx.fillStyle = '#FFFFFF';
  ctx.textAlign = 'left';
  ctx.font = `700 ${timeFont}px 'Helvetica Neue', Arial, sans-serif`;
  ctx.fillText(timeString, leftX, timeY);

  ctx.font = `${dateFont}px 'Helvetica Neue', Arial, sans-serif`;
  ctx.fillText(dateString, leftX, dateY);

  ctx.font = `${locationFont}px 'Helvetica Neue', Arial, sans-serif`;
  ctx.globalAlpha = 0.9;
  ctx.fillText(locationString, leftX, locationY);
  ctx.globalAlpha = 1;

  ctx.textAlign = 'right';
  ctx.font = `600 ${nameFont}px 'Helvetica Neue', Arial, sans-serif`;
  ctx.fillText(userName, rightX, nameY);

  ctx.font = `${jobFont}px 'Helvetica Neue', Arial, sans-serif`;
  ctx.globalAlpha = 0.85;
  ctx.fillText(userJob, rightX, jobY);
  ctx.globalAlpha = 1;
}

let cachedLocation = null;
let locationPromise = null;

function getLocationString() {
  if (cachedLocation) return Promise.resolve(cachedLocation);
  if (locationPromise) return locationPromise;

  locationPromise = new Promise((resolve) => {
    const fallback = 'Lokasi tidak tersedia';
    if (!navigator.geolocation) {
      cachedLocation = fallback;
      resolve(cachedLocation);
      return;
    }

    navigator.geolocation.getCurrentPosition(async ({ coords }) => {
      try {
        const response = await fetch(
          `https://nominatim.openstreetmap.org/reverse?format=json&lat=${coords.latitude}&lon=${coords.longitude}`
        );
        const data = await response.json();
        const city = data?.address?.city || data?.address?.town || data?.address?.village || '';
        const state = data?.address?.state || '';
        cachedLocation = city ? (state ? `${city}, ${state}` : city) : (state || 'Lokasi tidak diketahui');
      } catch {
        cachedLocation = fallback;
      }
      resolve(cachedLocation);
    }, () => {
      cachedLocation = fallback;
      resolve(cachedLocation);
    }, { timeout: 5000, maximumAge: 300000 });
  });

  return locationPromise;
}

export function addTimestampToImage(imageSrc, userName, userJob) {
  return new Promise((resolve) => {
    const img = new Image();
    img.crossOrigin = 'anonymous';

    img.onload = async () => {
      const maxSize = 2048;
      const scale = Math.min(1, maxSize / Math.max(img.width, img.height));
      const canvas = document.createElement('canvas');
      const ctx = canvas.getContext('2d');
      canvas.width = Math.round(img.width * scale);
      canvas.height = Math.round(img.height * scale);
      ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

      const locationString = await getLocationString();
      drawTimestampOverlay(canvas, ctx, locationString, userName, userJob);
      canvas.toBlob((blob) => resolve(blob), 'image/jpeg', 0.92);
    };

    img.src = imageSrc;
  });
}

export async function normalizeImageFile(file, userName, userJob) {
  const fromCamera = await isImageFromCamera(file);

  if (!fromCamera) {
    return file;
  }

  const imageUrl = URL.createObjectURL(file);
  const blob = await addTimestampToImage(imageUrl, userName, userJob);
  URL.revokeObjectURL(imageUrl);
  return blobToFile(blob, file.name);
}
