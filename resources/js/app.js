import './bootstrap';
import Alpine from 'alpinejs';

// FontAwesome
import { library, dom } from '@fortawesome/fontawesome-svg-core';
import {
  faTimes, faExclamationCircle, faShieldAlt, faClock, faInfoCircle,
  faCheckCircle, faStar, faHome, faArrowLeft, faEnvelope, faSearch,
  faSave, faMapMarkerAlt, faLaptop, faEye, faChevronLeft, faHistory,
  faExternalLinkAlt, faCog, faInbox, faCloudUploadAlt, faCheck, faTrash,
  faUpload, faTruck, faGlobe, faExclamationTriangle, faShoppingBag, faPlus,
  faEdit, faBars, faBox, faBoxes, faBoxOpen, faCalendar, faChartBar,
  faChartLine, faChevronDown, faComments, faDesktop, faDownload, faFilter,
  faFileAlt, faFileCsv, faFileImport, faFolderOpen, faGift, faHeadset,
  faImage, faImages, faKey, faLeaf, faLink, faList, faLock, faMobileAlt,
  faMoneyBillWave, faMoon, faPaintRoller, faPaperPlane, faPenFancy, faPhone,
  faPhoneAlt, faRedo, faReply, faShareAlt, faShoppingCart, faSignInAlt,
  faSignOutAlt, faSlidersH, faSpinner, faSun, faSync, faTag, faTags,
  faThLarge, faTimesCircle, faTools, faUndo, faUser, faUsers, faBan,
  faCertificate, faCity, faConciergeBell, faCouch, faCreditCard, faBuilding,
  faEnvelopeOpen, faExchangeAlt, faAddressBook, faAlignLeft, faArchive
} from '@fortawesome/free-solid-svg-icons';
import { faFacebookF, faInstagram, faLinkedinIn, faTiktok, faWhatsapp, faGithub, faDiscord } from '@fortawesome/free-brands-svg-icons';

library.add(
  faTimes, faExclamationCircle, faShieldAlt, faClock, faInfoCircle,
  faCheckCircle, faStar, faHome, faArrowLeft, faEnvelope, faSearch,
  faSave, faMapMarkerAlt, faLaptop, faEye, faChevronLeft, faHistory,
  faExternalLinkAlt, faCog, faInbox, faCloudUploadAlt, faCheck, faTrash,
  faUpload, faTruck, faGlobe, faExclamationTriangle, faShoppingBag, faPlus,
  faEdit, faBars, faBox, faBoxes, faBoxOpen, faCalendar, faChartBar,
  faChartLine, faChevronDown, faComments, faDesktop, faDownload, faFilter,
  faFileAlt, faFileCsv, faFileImport, faFolderOpen, faGift, faHeadset,
  faImage, faImages, faKey, faLeaf, faLink, faList, faLock, faMobileAlt,
  faMoneyBillWave, faMoon, faPaintRoller, faPaperPlane, faPenFancy, faPhone,
  faPhoneAlt, faRedo, faReply, faShareAlt, faShoppingCart, faSignInAlt,
  faSignOutAlt, faSlidersH, faSpinner, faSun, faSync, faTag, faTags,
  faThLarge, faTimesCircle, faTools, faUndo, faUser, faUsers, faBan,
  faCertificate, faCity, faConciergeBell, faCouch, faCreditCard, faBuilding,
  faEnvelopeOpen, faExchangeAlt, faAddressBook, faAlignLeft, faArchive,
  faFacebookF, faInstagram, faLinkedinIn, faTiktok, faWhatsapp, faGithub, faDiscord
);
dom.watch();

// Utils
import './utils/Toast'; // Global toast
import PhoneInput from './utils/PhoneInput';

// Components
import Navbar from './components/Navbar';
import MobileMenu from './components/MobileMenu';
import FiltersDrawer from './components/FiltersDrawer';
import GalleryModal from './components/GalleryModal';
import Sliders from './components/Sliders';

// Modules
import Cart from './modules/Cart';
import Forms from './modules/Forms';
import Animations from './modules/Animations';

/**
 * Frontend Application Entry Point
 */
class FrontendApp {
  constructor() {
    this.init();
  }

  init() {
    // Core
    this.initAlpine();

    // UI Components
    new Navbar();
    new MobileMenu();
    new FiltersDrawer();
    new GalleryModal();
    new Sliders();
    new PhoneInput();

    // Feature Modules
    new Cart();
    new Forms();
    new Animations();
  }

  initAlpine() {
    window.Alpine = Alpine;
    Alpine.start();
  }
}

// Start Application
document.addEventListener('DOMContentLoaded', () => {
  new FrontendApp();
});
