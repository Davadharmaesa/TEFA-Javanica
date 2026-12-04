import http from 'k6/http';
import { sleep } from 'k6';

export const options = {
  vus: 10,
  duration: '30s',
};

export default function () {
  http.get('https://tajbi.poliwangi.ac.id/jbi24024/');
  sleep(1);
}
