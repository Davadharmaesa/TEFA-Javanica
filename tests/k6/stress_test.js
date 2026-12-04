import http from 'k6/http';
import { sleep } from 'k6';

export const options = {
  // Beban bertahap agar tidak memicu pemblokiran firewall kampus
  stages: [
    { duration: '30s', target: 23 }, // Tahap 1: Naik bertahap ke 20 user
  ],
};

export default function () {
  http.get('https://tajbi.poliwangi.ac.id/jbi24024/');
  sleep(1);
}
